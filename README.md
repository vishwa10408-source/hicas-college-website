# Hindusthan College website

## Run the standalone HTML website

The finished website is in [`html-site/`](./html-site/). It uses regular HTML,
CSS, and browser JavaScript and does not need React or npm to run.

From this project directory, start a local web server:

```bash
python3 -m http.server 8000 --directory html-site
```

Open <http://localhost:8000/> and stop the server with `Ctrl+C`.

Edit page content in the corresponding `.html` file, shared design in
`html-site/css/`, and interactive behavior in `html-site/js/script.js`.
College and campus images are in `html-site/assets/images/`, and the SVG icon
collection is in `html-site/assets/icons/`. The site uses Google Fonts online;
an internet connection is needed to load those fonts.

## Original React source and backup

The React pages, components, build configuration, and dependency manifests have
been removed from the active project. The complete original project is preserved
in the verified backup:
`../college_project-react-full-backup-20261128-1631.tar.gz`.

The standalone website itself is in `html-site/` and does not require React,
npm, or a build step.
