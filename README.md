# Saksham Bharti Website (`sakshambharti.org`)

Official website, **Swami Vivekananda Aajeevika Mahotsav Job Fair** candidate/company/volunteer portals, analytics dashboard, and admin backend for **Saksham Bharti Foundation** (developed & maintained by **Prayogbharti Foundation**).

## Local Development → GitHub → Server Deployment Workflow

### 1. Local Setup (Antigravity)
1. Open `/Users/narender/Documents/Sakshambharti_Website` in Antigravity.
2. Copy `.env.example` to `.env` for local runs if needed (`.env` is gitignored and never pushed to GitHub).
3. Make edits, test, and push to GitHub:
   ```bash
   git status
   git add -A
   git commit -m "Describe your change"
   git push origin main
   ```

### 2. Deploy Latest Changes to Production Server (`sakshambharti.org`)
SSH into the server and pull from GitHub inside `/home4/sakasxin/sakshambharti.org`:
```bash
ssh sakasxin@116.206.104.113
cd /home4/sakasxin/sakshambharti.org
git pull origin main
```
*(Production secrets in `.env`, `uploads/`, `logs/`, and `tmp/` are excluded by `.gitignore` and remain untouched on the server.)*
