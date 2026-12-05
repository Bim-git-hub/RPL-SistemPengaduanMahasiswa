# SIRENA — GitHub Pages demo

Static GitHub Pages demo. **Demo only**, not production.

- No PHP, no backend, no database, no server authentication, no server encryption.
- Client-side login + `localStorage`; data synthetic; local to one browser.
- Demo accounts use `demo12345`.
- Real recorded demo should use local PHP SIRENA + Cloudflare Tunnel, not this Pages site.

## Deploy

Enable GitHub Pages -> Source: GitHub Actions, then push `main`.
Workflow `.github/workflows/pages.yml` uploads `site/`.

Local static check:
```bash
python -m http.server 8000 --directory site
```
