# Roadmap

## Bugs

- The "View all results" button of the alert email opens the search without filters: `SearchAlertMail::buildSearchUrl()` sends `technologies` and `provinces`, and the search reads `tech[]`, `prov[]` and `q`. Build it with `SearchUrl::withFilters()`, as the dashboard link should too.
- The map popup in `resources/js/map.js` puts the company name, city, province and technologies into the HTML unescaped. Escape them with the `escapeHtml` that `search.js` already has.

## Refactors

- Add CI with GitHub Actions: run Pint and the test suite on every push, and show the badge in the README.
- Add a summary table company–technology (offer count and last offer date) to replace the four-table join repeated across `LandingPages`, `LandingController`, `Company` and the salary and tendency endpoints.
- Simplify the fetch orchestration with batch callbacks instead of the polling command.
- Retire the versioned enrichment snapshot now that production data lives in the database.
- Honour the free-text `query` filter in search alerts.
- Move the Google Translate key out of the URL and into a header.

## Ideas

- Trends by province: first carry the province filter into the trends view (same lines per technology, only the offers of that province), later compare provinces for one technology. The province would come from the company, not from each offer, and small provinces will need quarterly buckets or a low-sample warning so the lines do not turn into noise.
- Translate the logged-in area: the dashboard (alerts, saved companies, alert channels), the social login buttons, the unsubscribe page and the salary summary on the company page are hard-coded in English in every locale. The same goes for the facet search placeholder, "Show more" and the company count on the map and trends views.
