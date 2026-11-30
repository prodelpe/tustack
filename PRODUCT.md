# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

**Principal: un desarrollador en España que busca trabajo.** Conoce su stack y quiere saber qué empresas contratan para él, en qué provincia y qué ofrecen. Cuando dos públicos tiran en direcciones distintas, manda este.

**Secundario: un recruiter o responsable de contratación que llega desde el CV del autor.** Pasa poco tiempo en el sitio y juzga por él el trabajo del autor. Lo que le convence es un producto real que funciona, no una página dirigida a él.

## Product Purpose

TuStack responde a una pregunta: ¿qué empresas en España contratan para tu stack? Cada noche recoge ofertas de empleo tecnológico de varios portales, detecta las tecnologías que pide cada oferta y agrupa las ofertas por empresa.

Es un proyecto personal que funciona en producción en tustack.es.

Tener éxito significa, sin orden de prioridad:

- Los desarrolladores usan de verdad la búsqueda, por tecnología y provincia, y llegan a las fichas de empresa y a las ofertas.
- Las landings de tecnología y de tecnología × provincia traen tráfico orgánico desde los buscadores.
- Quien llega desde el CV del autor entiende enseguida qué es el sitio y se va con buena impresión del trabajo.

Los registros y las suscripciones a alertas existen como funcionalidad, pero no son una medida de éxito.

## Positioning

Un portal de empleo lista anuncios. TuStack lista empresas. El stack que se muestra de cada empresa no lo declara ella: se deduce de las ofertas que esa empresa ha publicado, así que el directorio refleja lo que las empresas piden de verdad.

## Operating Context

- El visitante busca por tecnología y provincia y obtiene empresas, no anuncios, cada una con su stack agregado, ofertas abiertas, sector, tamaño, web y ubicación.
- Los mismos resultados se pueden ver en un mapa de España.
- Hay tendencias y rangos salariales por tecnología a lo largo del tiempo.
- Muchos visitantes aterrizan directamente en una página de tecnología o de tecnología × provincia desde un buscador, sin pasar por la home.
- Un usuario registrado puede guardar búsquedas y empresas y recibir alertas por correo o Telegram cuando una empresa nueva encaja. El acceso es con correo, GitHub o Google.
- Los datos vienen de Adzuna, Jooble y Tecnoempleo y se actualizan cada noche.
- El panel de administración (Filament) solo lo usa el autor.

## Capabilities and Constraints

- El ámbito es solo España, organizado por provincias.
- Tres idiomas con rutas localizadas: catalán, castellano e inglés. Toda página pública existe en los tres.
- La analítica no usa cookies (Umami autoalojado), así que no hay banner de consentimiento ni se puede introducir ninguno.
- Stack de frontend: Blade, Tailwind CSS 4, Alpine.js, Vite, con InstantSearch.js (Meilisearch), Leaflet, Chart.js y Tom Select.
- Terminología: empresa, oferta, tecnología, stack, provincia, búsqueda guardada, alerta.

- Tema claro y oscuro: sigue la preferencia del sistema y se puede forzar desde el pie.
- Las fuentes se sirven desde el propio dominio, sin CDN.

Expresamente sin decidir:

- Si el logo y los iconos actuales se mantienen o se redibujan.

## Brand Commitments

- El nombre es TuStack y el dominio es tustack.es.
- Los recursos actuales (`public/favicon.svg`, `public/apple-touch-icon.png`, `public/icon-512.png`, `public/images/og-default.png`) existen, pero no son vinculantes.

## Evidence on Hand

- Datos reales de producción: empresas, sus ofertas, tecnologías detectadas, rangos salariales y tendencias a lo largo del tiempo.
- Recuentos reales de empresas, tecnologías y provincias cubiertas.
- El entorno local funciona con empresas de demostración inventadas (`database/seeders/DemoSeeder.php`). Las cifras y los nombres que se ven en local no son reales y no se pueden citar como evidencia.

No hay testimonios, cifras de usuarios, logos de clientes ni menciones en prensa. El trabajo futuro no debe inventar ninguno: solo se pueden mostrar datos reales del producto.

## Product Principles

1. **Decide quien busca trabajo.** Cuando una decisión sirve al desarrollador que busca empleo o al visitante que juzga el proyecto, gana el desarrollador. El proyecto impresiona por ser útil.
2. **Empresas, no anuncios.** La empresa es la unidad de todo: resultados, páginas, mapa y alertas.
3. **Solo datos reales.** Cada número y cada nombre del sitio sale de los datos del propio producto.
4. **Cada página se explica sola.** Los visitantes llegan desde un buscador o desde un enlace del CV a cualquier página, así que cada una debe dejar claro qué es TuStack y qué hacer a continuación.
5. **Tres idiomas, el mismo peso.** Ninguna página se publica en un solo idioma.
