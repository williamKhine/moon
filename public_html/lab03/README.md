# Lab 03 — Pet Adoption

Static pages using the existing directory routes:

- `a/`: native HTML and CSS; no framework or JavaScript.
- `b/`: Bootstrap 5.3.8 CDN, responsive column grid, cards, buttons, navbar, badges, and a three-slide auto-cycling carousel with Bootstrap’s built-in previous/next controls and no custom JavaScript. Slides advance every five seconds, including while hovered.
- `c/`: Tailwind browser CDN v4; utility classes only, responsive grid, and card hover transitions.

All three share six fictional animal profiles, with simpler layouts suited to each technology. Pure CSS uses a basic grid and plain links. Bootstrap uses its default components and a featured carousel. Tailwind uses standard colour and spacing utilities, with no external custom CSS. Domestic animals have adoption details; wildlife profiles explain sanctuary sponsorship. Adoption and sponsorship links lead to the instructions section. No applications or payments are collected.

## Run locally

From the project root:

```sh
python3 -m http.server 8030 --directory public_html
```

Open `http://localhost:8030/lab03/`.

## Native CSS requirements

`a/style.css` defines explicit media queries for below 640px, 640–1024px, and above 1024px. It uses CSS Grid and Flexbox, fluid `clamp()` typography/spacing, percentages and rem units, `:hover`, `:focus-visible`, a `.button::after` pseudo-element, and child, descendant, and adjacent-sibling combinators. It also supports keyboard focus. Tailwind transitions respect reduced motion.

## Assets and deployment

Animal images use absolute Unsplash image URLs. Bootstrap and Tailwind are CDN dependencies, so internet access is required for those versions. Keep the full `lab03/` directory together. Pure CSS follows Lab 02’s simple styling; Bootstrap uses its default appearance, and Tailwind uses standard utility classes.

Upload `lab03/` into the student account's `public_html/` directory, preserving its structure. The intended public paths are `/~pkhine/lab03/`, `/~pkhine/lab03/a/`, `/~pkhine/lab03/b/`, and `/~pkhine/lab03/c/`. Check public access and permissions after upload.

The source implementation does not submit to D2L. The separate PDF report still needs the student's comparative responses (100–250 words each) and verified clickable public URLs. Submit that PDF and the source ZIP on D2L.
