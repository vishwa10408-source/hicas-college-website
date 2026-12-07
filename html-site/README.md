# Hindusthan College website (HTML version)

This folder is the standalone website. It uses regular HTML pages, CSS, and
browser JavaScript. You do not need React, npm, or a build step to run it.

## Run locally

From the project directory, start Python's simple web server:

```bash
python3 -m http.server 8000 --directory html-site
```

Then open <http://localhost:8000/> in your browser. Stop the server with
`Ctrl+C`.

The HTML pages live in this folder, shared styles are in `css/`, browser
behavior is in `js/script.js`, images are in `assets/images/`, and icons are in
`assets/icons/`. The site uses Google Fonts online, so those fonts require an
internet connection.

Each page includes a brief Hindusthan-branded loading screen. Its logo, motion,
and progress indicator are managed in `js/script.js` and
`css/enhancements.css`; the animation respects the browser's reduced-motion
preference and automatically dismisses if a resource takes too long.
