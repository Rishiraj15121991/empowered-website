# EmpowerEd Community Initiative website

Static website for EmpowerEd, a not-for-profit teaching children and teens (ages 4 to 18) with disabilities in Ontario and supporting their families.

## Pages

| File | Page |
| --- | --- |
| `index.html` | Home: welcome, quick paths, programs, commitments, family resources teaser |
| `programs.html` | Learn Your Way, Ready for Life, Friends & Fun Club and Family Compass |
| `about.html` | Mission, values, approach, team and board |
| `families.html` | Plain-language guides to IEPs, the IPRC, SSAH, ACSD and the Ontario Autism Program |
| `get-involved.html` | Volunteering, school and community partnerships, student placements |
| `contact.html` | Get Support inquiry form and contact details |
| `careers.html` | Instructor and facilitator jobs |
| `accessibility.html` | Accessibility statement (AODA, WCAG 2.1 AA) |
| `privacy.html` | Privacy policy following PIPEDA |
| `images/` | Editorial collage illustrations (artwork, not photos of participants) and favicon |

## Hosting on Namecheap from GitHub

Two ways to publish this repository to Namecheap shared hosting (cPanel). Use one.

### Option A: automatic upload with GitHub Actions (recommended)

Every push to `main` uploads the site to `public_html` over FTPS.

1. In cPanel, open **FTP Accounts** and note the FTP server, username and password (or create an FTP account for `public_html`).
2. In this GitHub repository, open **Settings → Secrets and variables → Actions** and add `FTP_SERVER`, `FTP_USERNAME` and `FTP_PASSWORD`.
3. If the FTP account opens directly inside `public_html` (common for extra FTP accounts), add a repository **variable** `FTP_SERVER_DIR` with the value `./`. The main cPanel FTP login needs nothing extra.
4. Open the **Actions** tab, enable workflows if GitHub asks, choose **Deploy to Namecheap** and click **Run workflow**. After that, every push deploys automatically.

### Option B: cPanel Git Version Control

1. In cPanel, open **Files → Git Version Control → Create**, turn on **Clone a Repository** and paste this repository's URL. A private repository needs an SSH deploy key: create one in cPanel's **SSH Access**, then add its public key under the GitHub repository's **Settings → Deploy keys**.
2. Use a repository path outside `public_html`, for example `repositories/empowered-website`.
3. To publish, open **Manage → Pull or Deploy**, click **Update from Remote**, then **Deploy HEAD Commit**. The `.cpanel.yml` file copies the site into `public_html`.

### After either option

- Turn on SSL for the domain in cPanel (Namecheap includes free SSL on its hosting plans). The `.htaccess` file then redirects every visit to HTTPS.
- The site uses `https://empoweredcommunityinitiative.com` in canonical tags, social tags, structured data, `sitemap.xml` and `robots.txt`. Point that domain at the Namecheap hosting.

The repository also stays connected to Vercel, which builds a preview of every push. Disconnect it in Vercel if you no longer need it.

## Before launch

- Replace every placeholder in square brackets, especially [City], [Phone], [Email], [Address], [Hours], the land acknowledgment, program formats and fees, team bios, and the privacy policy's service providers.
- Connect the inquiry form to email delivery. It currently validates and shows a thank-you message but sends nothing.
- Have the privacy policy reviewed by a lawyer.
- Run an accessibility check (for example WAVE or axe) after the real content is in.
