# Theme fonts

Self-hosted WOFF2 files, declared in `theme.json` (`settings.typography.fontFamilies[].fontFace`).
Each family is split into Latin and Latin Extended subsets with `unicode-range`, so browsers only
download what a page actually uses.

| File | Family | Style | Weight |
|---|---|---|---|
| `montserrat-latin.woff2`, `montserrat-latin-ext.woff2` | Montserrat (variable) | normal | 300–700 |
| `montserrat-italic-latin.woff2`, `montserrat-italic-latin-ext.woff2` | Montserrat (variable) | italic | 300–700 |
| `lato-400-latin.woff2`, `lato-400-latin-ext.woff2` | Lato | normal | 400 |
| `lato-700-latin.woff2`, `lato-700-latin-ext.woff2` | Lato | normal | 700 |

`montserrat-latin.woff2` is preloaded (see `App/Theme/Assets.php`, filter `starter/preload_fonts`).

## License

Montserrat (© The Montserrat Project Authors) and Lato (© Łukasz Dziedzic) are licensed under the
[SIL Open Font License, Version 1.1](https://openfontlicense.org/). Files were obtained from Google Fonts.
