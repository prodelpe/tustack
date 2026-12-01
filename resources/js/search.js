import { instantMeiliSearch } from '@meilisearch/instant-meilisearch'
import { buildLinkUrl, companyUrl } from './utils/url'
import instantsearch from 'instantsearch.js'
import { history } from 'instantsearch.js/es/lib/routers'
import {
    searchBox,
    refinementList,
    clearRefinements,
    hits,
    pagination,
    configure,
    sortBy,
} from 'instantsearch.js/es/widgets'
import { connectRefinementList } from 'instantsearch.js/es/connectors'

const INDEX_NAME = 'devstack_companies'
const DEFAULT_SORT = `${INDEX_NAME}:last_offer_at:desc`
const SORT_OPTIONS = [
    { label: window.__I18N__.sortRecentActivity, value: DEFAULT_SORT },
    { label: window.__I18N__.sortMostOffers,     value: `${INDEX_NAME}:active_offers_count:desc` },
    { label: window.__I18N__.sortNameAZ,         value: `${INDEX_NAME}:name:asc` },
]
const VISIBLE_TECHNOLOGIES = 5
const POPULAR_TECHNOLOGIES = 6

const { searchClient } = instantMeiliSearch(
    window.__MEILISEARCH_HOST__,
    window.__MEILISEARCH_KEY__,
)

let excludeConsultancies = new URLSearchParams(window.location.search).get('excl_cons') === '1'
let excludeRecruitment   = new URLSearchParams(window.location.search).get('excl_rec') === '1'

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
                    q: index.query || undefined,
                    tech: techs?.length ? techs : undefined,
                    prov: provs?.length ? provs : undefined,
                    page: index.page > 1 ? index.page : undefined,
                    sort: index.sortBy !== DEFAULT_SORT ? index.sortBy : undefined,
                    excl_cons: excludeConsultancies ? '1' : undefined,
                    excl_rec:  excludeRecruitment   ? '1' : undefined,
                }
            },
            routeToState(routeState) {
                const toArray = v => !v ? [] : Array.isArray(v) ? v : [v]
                return {
                    'devstack_companies': {
                        query: routeState.q || '',
                        page: routeState.page || 1,
                        sortBy: routeState.sort || DEFAULT_SORT,
                        refinementList: {
                            technology_names: toArray(routeState.tech),
                            province_name: toArray(routeState.prov),
                        },
                    },
                }
            },
        },
    },
})

const facetSelect = connectRefinementList(renderFacetSelect)
const popularTechnologies = connectRefinementList(renderPopularTechnologies)

function renderFacetSelect({ items, widgetParams }, isFirstRender) {
    const { container, attribute, allLabel, sentenceLabel } = widgetParams
    const element = document.querySelector(container)

    if (!element) {
        return
    }

    if (isFirstRender) {
        const select = document.createElement('select')
        select.setAttribute('aria-label', allLabel)
        select.addEventListener('change', event => selectOnly(attribute, event.target.value))
        element.appendChild(select)
    }

    const select = element.querySelector('select')
    const selected = items.filter(item => item.isRefined)
    const options = [`<option value="">${escapeHtml(allLabel)}</option>`]

    if (selected.length > 1) {
        options.push(`<option value="__several__" disabled>${window.__I18N__.severalSelected.replace(':count', selected.length)}</option>`)
    }

    items.forEach(item => {
        options.push(`<option value="${escapeHtml(item.value)}">${escapeHtml(item.label)} (${item.count})</option>`)
    })

    select.innerHTML = options.join('')
    select.value = selected.length === 1 ? selected[0].value : (selected.length > 1 ? '__several__' : '')
    element.querySelector('.query-field__value').textContent = sentenceValue(selected, sentenceLabel)
}

function sentenceValue(selected, sentenceLabel) {
    if (selected.length === 0) {
        return sentenceLabel
    }

    const [first, ...rest] = selected

    return rest.length === 0 ? first.label : `${first.label} +${rest.length}`
}

function renderPopularTechnologies({ items }) {
    const element = document.querySelector('#hero-popular')

    if (!element) {
        return
    }

    if (items.length === 0) {
        element.innerHTML = ''

        return
    }

    const chips = items.map(item => {
        const modifier = item.isRefined ? ' popular__chip--active' : ''

        return `<button type="button" class="popular__chip${modifier}" aria-pressed="${item.isRefined}" data-value="${escapeHtml(item.value)}">${escapeHtml(item.label)}</button>`
    })

    element.innerHTML = `<span>${window.__I18N__.popularTechnologies}</span>${chips.join('')}`
}

document.querySelector('#hero-popular')?.addEventListener('click', event => {
    const chip = event.target.closest('[data-value]')

    if (!chip) {
        return
    }

    const { value } = chip.dataset
    const selected = selectedValues('technology_names')
    const isOnlySelection = selected.length === 1 && selected[0] === value

    selectOnly('technology_names', isOnlySelection ? '' : value)
})

search.addWidgets([
    configure({
        hitsPerPage: 12,
    }),

    sortBy({ container: '#sort-by', items: SORT_OPTIONS }),
    sortBy({ container: '#sort-by-panel', items: SORT_OPTIONS }),

    searchBox({
        container: '#searchbox',
        placeholder: window.__I18N__.searchPlaceholder,
        showReset: true,
    }),

    refinementList({
        container: '#filter-technologies',
        attribute: 'technology_names',
        searchable: true,
        searchablePlaceholder: window.__I18N__.facetSearch,
        limit: 10,
        showMore: true,
        showMoreLimit: 100,
        sortBy: ['count:desc', 'name:asc'],
        templates: {
            showMoreText: ({ isShowingMore }) => isShowingMore ? window.__I18N__.showLess : window.__I18N__.showMore,
        },
    }),

    refinementList({
        container: '#filter-provinces',
        attribute: 'province_name',
        searchable: true,
        searchablePlaceholder: window.__I18N__.facetSearch,
        limit: 10,
        showMore: true,
        showMoreLimit: 100,
        sortBy: ['count:desc', 'name:asc'],
        templates: {
            showMoreText: ({ isShowingMore }) => isShowingMore ? window.__I18N__.showLess : window.__I18N__.showMore,
        },
    }),

    facetSelect({
        container: '#hero-technology',
        attribute: 'technology_names',
        allLabel: window.__I18N__.anyTechnology,
        sentenceLabel: window.__I18N__.queryAnyTechnology,
        limit: 100,
        sortBy: ['count:desc', 'name:asc'],
    }),

    facetSelect({
        container: '#hero-province',
        attribute: 'province_name',
        allLabel: window.__I18N__.anyProvince,
        sentenceLabel: window.__I18N__.queryAnyProvince,
        limit: 100,
        sortBy: ['name:asc'],
    }),

    popularTechnologies({
        attribute: 'technology_names',
        limit: POPULAR_TECHNOLOGIES,
        sortBy: ['count:desc', 'name:asc'],
    }),

    hits({
        container: '#hits',
        templates: {
            item: hit => companyCard(hit),
            empty: `<p class="hits-empty">${window.__I18N__.noCompaniesFound}</p>`,
        },
    }),

    clearRefinements({
        container: '#clear-filters',
        templates: {
            resetLabel: window.__I18N__.clearFilters,
        },
    }),

    pagination({
        container: '#pagination',
    }),
])

function companyCard(hit) {
    const activeOffers = hit.active_offers_count ?? 0
    const offersCaption = activeOffers === 1 ? window.__I18N__.offerCaption : window.__I18N__.offersCaption

    return `
        <a href="${companyUrl(hit.slug)}" class="hit-card">
            <div>
                <h2 class="hit-card__name">
                    <span class="hit-card__name-text">${escapeHtml(hit.name)}</span>
                    ${hit.is_consultancy ? `<span class="hit-card__type-badge">${window.__I18N__.consultoria}</span>` : ''}
                    ${hit.is_recruitment ? `<span class="hit-card__type-badge">${window.__I18N__.recruitment}</span>` : ''}
                </h2>
                ${locationLabel(hit) ? `<p class="hit-card__location">${escapeHtml(locationLabel(hit))}</p>` : ''}
                <div class="hit-card__techs">${technologyBadges(hit.technology_names ?? [])}</div>
            </div>
            <p class="hit-card__offers${activeOffers === 0 ? ' hit-card__offers--none' : ''}">
                <b>${activeOffers}</b>
                <span>${offersCaption}</span>
            </p>
        </a>
    `
}

function locationLabel({ city, province_name: province }) {
    if (!city) {
        return province ?? ''
    }

    if (!province || city === province) {
        return city
    }

    return `${city}, ${province}`
}

function technologyBadges(technologyNames) {
    const selected = selectedValues('technology_names')
    const matches = technologyNames.filter(name => selected.includes(name))
    const others = technologyNames.filter(name => !selected.includes(name))
    const visible = [...matches, ...others].slice(0, Math.max(VISIBLE_TECHNOLOGIES, matches.length))
    const hiddenCount = technologyNames.length - visible.length

    const badges = visible.map(name => {
        const modifier = selected.includes(name) ? ' hit-card__tech--match' : ''

        return `<span class="hit-card__tech${modifier}">${escapeHtml(name)}</span>`
    })

    if (hiddenCount > 0) {
        badges.push(`<span class="hit-card__tech hit-card__tech--more">${window.__I18N__.moreTechnologies.replace(':count', hiddenCount)}</span>`)
    }

    return badges.join('')
}

function selectedValues(attribute) {
    return search.getUiState()[INDEX_NAME]?.refinementList?.[attribute] ?? []
}

function selectOnly(attribute, value) {
    search.setUiState(uiState => {
        const indexState = uiState[INDEX_NAME] ?? {}

        return {
            ...uiState,
            [INDEX_NAME]: {
                ...indexState,
                page: 1,
                refinementList: {
                    ...indexState.refinementList,
                    [attribute]: value ? [value] : [],
                },
            },
        }
    })
}

function escapeHtml(text) {
    const entities = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }

    return String(text ?? '').replace(/[&<>"']/g, character => entities[character])
}

let trackedTechs = new Set()
let salaryFetchTimer = null
let lastSalaryTechs = ''

function formatSalary(value) {
    return value ? Math.round(value / 1000) + 'k' : null
}

function renderSalaryInsights(insights) {
    const container = document.getElementById('salary-insights')
    if (!container) return

    if (!insights.length) {
        container.classList.add('hidden')
        container.innerHTML = ''
        return
    }

    const items = insights.map(({ name, range_min, range_max, offers_count }) => {
        const min = formatSalary(range_min)
        const max = formatSalary(range_max)
        const range = [min, max].filter(Boolean).join('–')
        const offersLabel = offers_count === 1 ? window.__I18N__.offer : window.__I18N__.offers

        return `<span class="salary__item">
            <span class="salary__name">${escapeHtml(name)}</span>
            <span class="salary__range salary__reveal">${range} €</span>
            <span class="salary__count salary__reveal">${offers_count} ${offersLabel}</span>
        </span>`
    }).join('')

    container.innerHTML = `<div class="salary">${items}</div>`
    container.classList.remove('hidden')
}

function renderSalaryLoading(technologyNames) {
    const container = document.getElementById('salary-insights')
    if (!container) return

    const items = technologyNames.map(name => `<span class="salary__item" aria-busy="true">
        <span class="salary__name">${escapeHtml(name)}</span>
        <span class="salary__spinner"></span>
    </span>`).join('')

    container.innerHTML = `<div class="salary">${items}</div>`
    container.classList.remove('hidden')
}

function fetchSalaryInsights(techs) {
    if (!window.__SALARY_INSIGHTS_URL__ || !techs.length) {
        renderSalaryInsights([])
        return
    }

    const key = techs.slice().sort().join(',')
    if (key === lastSalaryTechs) return
    lastSalaryTechs = key

    renderSalaryLoading(techs)

    clearTimeout(salaryFetchTimer)
    salaryFetchTimer = setTimeout(() => {
        const params = new URLSearchParams()
        techs.forEach(t => params.append('tech[]', t))
        fetch(`${window.__SALARY_INSIGHTS_URL__}?${params}`)
            .then(r => r.json())
            .then(renderSalaryInsights)
            .catch(() => {})
    }, 300)
}

function trackNewTechs(techs, province) {
    if (window.__IS_ADMIN__) return

    const newTechs = techs.filter(t => !trackedTechs.has(t))
    if (!newTechs.length) return

    newTechs.forEach(t => trackedTechs.add(t))

    fetch(window.__TRACK_SEARCH_URL__, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ technologies: newTechs, province: province || null }),
        keepalive: true,
    }).catch(() => {})
}

search.on('render', () => {
    const state = search.getUiState()['devstack_companies'] || {}
    const techs = state.refinementList?.technology_names || []
    const provs  = state.refinementList?.province_name || []

    trackNewTechs(techs, provs[0])

    fetchSalaryInsights(techs)

    window.dispatchEvent(new CustomEvent('search-updated', {
        detail: {
            technologies: techs,
            provinces: provs,
            query: state.query || '',
        }
    }))

    const nbHits = search.helper?.lastResults?.nbHits ?? 0
    renderTotal(nbHits)
    const pagination = document.getElementById('pagination')
    if (pagination) pagination.style.display = nbHits === 0 ? 'none' : ''

    const mapLink = document.getElementById('map-link')
    if (mapLink && window.__MAP_URL__) {
        mapLink.href = buildLinkUrl(window.__MAP_URL__, { techs, provs, excludeConsultancies, excludeRecruitment })
    }

    const trendsLink = document.getElementById('trends-link')
    if (trendsLink && window.__TENDENCIES_URL__) {
        trendsLink.href = buildLinkUrl(window.__TENDENCIES_URL__, { techs })
    }
})

let shownTotal = null
let totalAnimation = null

function renderTotal(total) {
    const counter = document.getElementById('total-count')
    const caption = document.getElementById('total-caption')

    if (!counter || total === shownTotal) {
        return
    }

    caption.textContent = total === 1 ? window.__I18N__.totalCaptionOne : window.__I18N__.totalCaption
    cancelAnimationFrame(totalAnimation)

    const from = shownTotal
    shownTotal = total

    if (from === null || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        counter.textContent = formatCount(total)

        return
    }

    const startedAt = performance.now()

    function tick(now) {
        const progress = Math.min(1, (now - startedAt) / 450)
        const eased = 1 - Math.pow(1 - progress, 4)
        counter.textContent = formatCount(Math.round(from + (total - from) * eased))

        if (progress < 1) {
            totalAnimation = requestAnimationFrame(tick)
        }
    }

    totalAnimation = requestAnimationFrame(tick)
}

function formatCount(value) {
    return value.toLocaleString(document.documentElement.lang, { useGrouping: 'always' })
}

search.start()

search.helper.on('change', (event) => {
    const techs = event.state.disjunctiveFacetsRefinements?.technology_names
        ?? event.state.facetsRefinements?.technology_names
        ?? []
    trackNewTechs(techs)
})

function buildFilters() {
    const parts = []
    if (excludeConsultancies) parts.push('is_consultancy = false')
    if (excludeRecruitment)   parts.push('is_recruitment = false')
    return parts.join(' AND ')
}

const excludeConsultanciesCheckbox = document.getElementById('exclude-consultancies')
const excludeRecruitmentCheckbox   = document.getElementById('exclude-recruitment')

if (excludeConsultanciesCheckbox) {
    if (excludeConsultancies) {
        excludeConsultanciesCheckbox.checked = true
        search.once('render', () => {
            search.helper.setQueryParameter('filters', buildFilters()).search()
        })
    }

    excludeConsultanciesCheckbox.addEventListener('change', (e) => {
        excludeConsultancies = e.target.checked
        search.helper.setQueryParameter('filters', buildFilters()).search()
    })
}

if (excludeRecruitmentCheckbox) {
    if (excludeRecruitment) {
        excludeRecruitmentCheckbox.checked = true
        search.once('render', () => {
            search.helper.setQueryParameter('filters', buildFilters()).search()
        })
    }

    excludeRecruitmentCheckbox.addEventListener('change', (e) => {
        excludeRecruitment = e.target.checked
        search.helper.setQueryParameter('filters', buildFilters()).search()
    })
}
