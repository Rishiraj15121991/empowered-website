# EmpowerEd Community Initiative website

Static website for EmpowerEd's toddler program, The Roots (19 months to 3 years, NE Calgary).

## Pages

| File | Page |
| --- | --- |
| `index.html` | Home: program overview, standards, daily rhythm and inquiry form |
| `roots.html` | The Roots program: curriculum, milestones, day schedule and FAQ |
| `toddler-daycare-calgary.html` | Parent guide to toddler daycare and early childhood education in Calgary (written for search) |
| `careers.html` | Early Childhood Educator job posting |
| `privacy.html` | Privacy policy under Alberta's Personal Information Protection Act (PIPA) |
| `images/` | Storybook illustrations and the favicon |
| `sitemap.xml`, `robots.txt` | Help search engines find every page |

## Hosting on Vercel

1. In Vercel, choose **Add New → Project** and import this repository.
2. Leave the framework preset as **Other**. There is no build command, and the output directory is the repository root.
3. Deploy.

The site address `https://empowered-website.vercel.app` is used in the canonical tags, social sharing tags, structured data, `sitemap.xml` and `robots.txt`. If Vercel gives you a different address, or when you connect your own domain, find and replace it across all files.

## Before launch

- Replace the placeholders in square brackets: [your@email], [careers@email], [privacy@email], [Phone], [Centre address], [Licence #], [Monthly fee], [Hourly wage range], [parent app], [Date], and the service providers and countries in the privacy policy table.
- Connect the inquiry form to email delivery. The form currently shows a thank-you message but doesn't send anything.
- Have the privacy policy reviewed by a lawyer.

## Getting found on Google

1. Add the site to Google Search Console and submit `sitemap.xml`.
2. Create a Google Business Profile for the centre with the same name, address and phone number as the website.
3. Post the ECE job on Alberta's ALIS job board and Job Bank, linking back to `careers.html`.
4. Ask local parent groups and directories to link to the site.
