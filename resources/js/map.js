import { instantMeiliSearch } from '@meilisearch/instant-meilisearch'
import { buildLinkUrl, companyUrl } from './utils/url'
import instantsearch from 'instantsearch.js'
import { history } from 'instantsearch.js/es/lib/routers'
import {
    refinementList,
    clearRefinements,
    configure,
    stats,
} from 'instantsearch.js/es/widgets'
import { connectHits } from 'instantsearch.js/es/connectors'
import L from './leaflet'
import 'leaflet.markercluster'
import 'leaflet/dist/leaflet.css'
import 'leaflet.markercluster/dist/MarkerCluster.css'
import '../css/map.css'

const companyPin = L.divIcon({ className: 'map-pin', iconSize: [18, 18], iconAnchor: [9, 9], popupAnchor: [0, -10] })

function clusterIcon(cluster) {
    const count = cluster.getChildCount()
    const size = count < 10 ? 34 : (count < 100 ? 42 : 50)

    return L.divIcon({ html: String(count), className: 'map-cluster', iconSize: [size, size] })
}

// Init map centered on Spain
const map = L.map('map').setView([40.4, -3.7], 6)
// OpenStreetMap refuses tiles when the browser does not say which site asks
// for them, and CloudPanel sends Referrer-Policy: same-origin on every page,
// which says nothing. The attribute on the tile images overrides it for them
// alone: OSM receives the origin, never a path or a search. The a/b/c
// subdomains are no longer recommended by OSM.
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    referrerPolicy: 'strict-origin-when-cross-origin',
}).addTo(map)

// Pins are placed in the province a company is filed under, so hundreds share a
// capital. Clusters show how many there are and split apart as you zoom in.
const markers = L.markerClusterGroup({ chunkedLoading: true, iconCreateFunction: clusterIcon }).addTo(map)

const { searchClient } = instantMeiliSearch(
    window.__MEILISEARCH_HOST__,
    window.__MEILISEARCH_KEY__,
)

let excludeConsultancies = new URLSearchParams(window.location.search).get('excl_cons') === '1'

const search = instantsearch({
    indexName: 'devstack_companies',
    searchClient,
    routing: {
        router: history({
            createURL({ qsModule, routeState, location }) {
                const query = qsModule.stringify(routeState, { encode: false })
                return `${location.pathname}${query ? '?' + query : ''}`
            },
        }),
        stateMapping: {
            stateToRoute(uiState) {
                const index = uiState['devstack_companies'] || {}
                const techs = index.refinementList?.technology_names
                const provs = index.refinementList?.province_name
                return {
                    tech: techs?.length ? techs : undefined,
                    prov:    provs?.length ? provs : undefined,
                    excl_cons: excludeConsultancies ? '1' : undefined,
                }
            },
            routeToState(routeState) {
                const toArray = v => !v ? [] : Array.isArray(v) ? v : [v]
                return {
                    'devstack_companies': {
                        refinementList: {
                            technology_names: toArray(routeState.tech),
                            province_name:    toArray(routeState.prov),
                        },
                    },
                }
            },
        },
    },
})

search.addWidgets([
    configure({
        hitsPerPage: 1000,
    }),

    stats({
        container: '#stats',
        templates: {
            text: ({ nbHits }) => window.__I18N__.companiesOnMap.replace(':count', nbHits),
        },
    }),

    refinementList({
        container: '#filter-technologies',
        attribute: 'technology_names',
        searchable: true,
        searchablePlaceholder: window.__I18N__.facetSearch,
        limit: 10,
        showMore: true,
        templates: {
            showMoreText: ({ isShowingMore }) => isShowingMore ? window.__I18N__.showLess : window.__I18N__.showMore,
        },
        sortBy: ['count:desc', 'name:asc'],
    }),

    refinementList({
        container: '#filter-provinces',
        attribute: 'province_name',
        searchable: true,
        searchablePlaceholder: window.__I18N__.facetSearch,
        limit: 10,
        showMore: true,
        templates: {
            showMoreText: ({ isShowingMore }) => isShowingMore ? window.__I18N__.showLess : window.__I18N__.showMore,
        },
        sortBy: ['count:desc', 'name:asc'],
    }),

    clearRefinements({
        container: '#clear-filters',
        templates: { resetLabel: window.__I18N__.clearFilters },
    }),

    connectHits(({ hits }) => {
        markers.clearLayers()

        const pins = []

        hits.forEach(hit => {
            if (!hit._geo) return

            const techs = (hit.technology_names || []).slice(0, 6).map(t => `<span class="map-popup__tech">${t}</span>`).join('')
            const location = [hit.city, hit.province_name].filter(Boolean).join(', ')

            const popup = `
                <div class="map-popup">
                    <a href="${companyUrl(hit.slug)}" class="map-popup__name">${hit.name}</a>
                    ${location ? `<p class="map-popup__location">${location}</p>` : ''}
                    <div class="map-popup__techs">${techs}</div>
                </div>
            `

            pins.push(L.marker([hit._geo.lat, hit._geo.lng], { icon: companyPin }).bindPopup(popup))
        })

        // One call for all of them: adding a thousand markers one by one
        // recalculates the clusters a thousand times.
        markers.addLayers(pins)
    })({}),
])

search.start()

search.on('render', () => {
    const state = search.getUiState()['devstack_companies'] || {}
    const techs = state.refinementList?.technology_names || []
    const provs  = state.refinementList?.province_name || []

    const listLink = document.getElementById('list-link')
    if (listLink && window.__HOME_URL__) {
        listLink.href = buildLinkUrl(window.__HOME_URL__, { techs, provs, excludeConsultancies })
    }

    const trendsLink = document.getElementById('trends-link')
    if (trendsLink && window.__TENDENCIES_URL__) {
        trendsLink.href = buildLinkUrl(window.__TENDENCIES_URL__, { techs })
    }
})

const excludeCheckbox = document.getElementById('exclude-consultancies')

if (excludeCheckbox) {
    const initialExclude = new URLSearchParams(window.location.search).get('excl_cons') === '1'
    if (initialExclude) {
        excludeCheckbox.checked = true
        search.once('render', () => {
            search.helper.setQueryParameter('filters', 'is_consultancy = false').search()
        })
    }

    excludeCheckbox.addEventListener('change', (e) => {
        excludeConsultancies = e.target.checked
        const filter = e.target.checked ? 'is_consultancy = false' : ''
        search.helper.setQueryParameter('filters', filter).search()
    })
}
