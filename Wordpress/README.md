# Invisio WordPress theme

This folder contains a WordPress theme converted from the Invisio static site design.

## Install

1. Copy the `invisio` folder into your WordPress install:
   - `wp-content/themes/invisio`
2. In **Appearance → Themes**, activate **Invisio**.
3. In **Settings → Reading**, set **Your homepage displays** to **A static page** and choose a Home page.

Zip option:

```text
WordPress/invisio/   →  zip as invisio.zip  →  Appearance → Themes → Add New → Upload Theme
```

After updating theme files locally, re-zip and re-upload (or replace files on the server).

## Menus (Appearance → Menus)

| Location | Used for |
|---|---|
| **Primary Menu** | Desktop header + mobile drawer |
| **Footer — Company** | Footer “Company” column |
| **Footer — Services** | Footer “Services” column |

Build the primary menu up to **3 levels**. If none is assigned, hardcoded fallback links are used. **Let’s talk** stays as a fixed header button.

## Page types (templates)

Assign a **Template** under Page Attributes. Empty page content shows the default layout for that type; filled content (patterns/shortcodes) lets you reorder sections.

| Template | Typical pages | Default stack |
|---|---|---|
| *(front page)* | Home | Home sections |
| **Service page** | Programmes, Online, Bootcamps, Learning philosophy, Facilitation, Coaching, Insights | Hero → body for that slug → CTA |
| **About page** | Our History, Our Approach | Hero → body → CTA |
| **Team** | Our Team | Hero → profiles → CTA |
| **Clients** | Our Clients | Hero → logo grid → quotes → CTA |
| **Contact** | Contact | Hero → call/chat/form → map |
| **Resources** | Resources | Hero → brochures/articles → CTA |

Hero lead text uses the page **Excerpt** when set; otherwise each slug has a default matching the HTML site.

## Reorderable sections

Edit any page → inserter → **Patterns** → one of:

- **Invisio Home** / **Shared** / **Service** / **About** / **Team** / **Clients** / **Contact** / **Resources**

Insert a **Full page** pattern for that type, then drag blocks to reorder or delete sections.

Shortcode form:

```text
[invisio_section name="page-hero"]
[invisio_section name="body-facilitation"]
[invisio_section name="page-cta"]
```

Useful section names:

| Name | What it is |
|---|---|
| `page-hero` / `page-cta` | Shared cream hero + bottom CTA |
| `body-programmes`, `body-facilitation`, `body-coaching`, `body-insights`, `body-bootcamps`, `body-online-programmes`, `body-learning-philosophy` | Service bodies from the HTML pages |
| `body-our-history`, `body-our-approach` | About bodies |
| `team-profiles` | Full Meet the team list |
| `clients-logos`, `clients-quotes` | Clients page blocks |
| `contact-channels`, `contact-map` | Contact page blocks |
| `resources-main`, `resources-cta` | Resources page blocks |
| `hero`, `clients`, `services`, … | Homepage-only sections |

You can mix shared sections across page types (e.g. put `clients-quotes` on a service page).

## Editable layout components (recommended)

Paste into the page **Text** tab (Classic Editor). Theme version **1.5.6** expands these shortcodes before `wpautop` so the Visual editor is less likely to break them.

| Shortcode | Purpose |
|---|---|
| `[invisio_page_hero lead="..."]Title[/invisio_page_hero]` | Page hero |
| `[invisio_section_open surface="dim"]` / `[invisio_section_close]` | Opens/closes a content band (use these — do **not** nest shortcodes inside `[invisio_band]`) |
| `[invisio_intro overline="..." title="..."]Lead[/invisio_intro]` | Section header |
| `[invisio_feature icon="forum" title="..." chips="A, B" text="Para one.||Para two."]` | Large feature card (use `text=` with `||` between paragraphs — avoids Visual editor breakage) |
| `[invisio_goals overline="..." title="..." lead="..."]` + nested `[invisio_goal icon="..." title="..."]Text[/invisio_goal]` | 2×2 card grid |
| `[invisio_page_cta title="..." button="..."]Text[/invisio_page_cta]` | Bottom CTA |
| `[invisio_page_links primary="..." primary_url="slug" secondary="..." secondary_url="slug"]` | Mid-page button row (e.g. History / Insights) |
| `[invisio_team_open]` / `[invisio_team_close]` | Team profiles band (`Team.html` layout) |
| `[invisio_team_member name="..." role="..." image="762" email="..." phone="..."]Bio||Bio[/invisio_team_member]` | One team profile (`image` = Media Library ID, URL, or theme filename) |
| `[invisio_resources]…[/invisio_resources]` | Resources page band |
| `[invisio_brochure_grid title="Brochures"]` + `[invisio_brochure title="..." image="1579" url="..."]` | Brochure covers grid |
| `[invisio_article_grid title="Articles"]` + `[invisio_article title="..." image="..." url="..." author="..."]` | Articles grid |
| `[invisio_resources_notice]` | Copyright notice |
| `[invisio_prose]...[/invisio_prose]` | Simple prose wrapper |

**Important:** Do not wrap other shortcodes inside `[invisio_band]…[/invisio_band]` — the Classic / block editor breaks that and leaves an empty `.wrap`. Use `[invisio_section_open]` … `[invisio_section_close]` instead.

**Facilitation example:** clear the page content, paste the starter from Patterns → **Invisio Components** → **Facilitation page (editable text)**, or see `inc/components.php` (`invisio_facilitation_editable_markup`). Edit words between the tags, then Update.

Section shortcodes still work as a fallback: `[invisio_section name="page-hero"]`, `body-facilitation`, `page-cta`, etc.

Hero title = page title · hero lead = page Excerpt (when using section shortcodes / Customizer).

## Edit homepage copy

Leave the Home page **content empty** so the default layout shows, then edit text here:

**Appearance → Customize → Invisio Homepage**

Sections: Hero, Clients, Services, About, How it works, Testimonials, Team, FAQ, Bottom CTA.

Reorder sections later with shortcodes on the page if needed; Customizer still supplies the wording.

## Create pages (recommended slugs)

| Page title | Slug | Template |
|---|---|---|
| Programmes | `programmes` | Service page |
| Online and Hybrid Programmes | `online-programmes` | Service page |
| Bootcamps | `bootcamps` | Service page |
| Learning Philosophy and Methodology | `learning-philosophy` | Service page |
| Facilitation | `facilitation` | Service page |
| Coaching | `coaching` | Service page |
| What is Insights? | `insights` | Service page |
| Our History | `our-history` | About page |
| Our Approach | `our-approach` | About page |
| Our Team | `team` | Team |
| Our Clients | `our-clients` | Clients |
| Resources | `resources` | Resources |
| Contact | `contact` | Contact |

Optional: while logged in as an admin, visit `/?invisio_seed_pages=1` once to create draft pages with the right templates.

## Content tips

- **Contact form**: replace the starter form by editing the page with patterns and adding a CF7/WPForms shortcode (or keep `contact-channels` and swap later).
- **Team roster**: edit `inc/team-members.php` or replace the `team-profiles` section with custom blocks.
- **Logo**: **Appearance → Customize → Site Identity → Logo**.

## Theme structure

```text
WordPress/invisio/
  page-templates/           Service, About, Team, Clients, Contact, Resources
  template-parts/
    home/section-*.php      Homepage sections
    sections/section-*.php  Shared + unique page sections
    pages/body-*.php        HTML page bodies (service/about)
  inc/
    sections.php            Shortcodes, patterns, default stacks
    team-members.php        Team roster data
    class-*-walker.php      Menus
```

## Notes

- Styles/JS come from `assets/css/invisio.css` and `assets/js/invisio.js`.
- Prefer Contact Form 7 / WPForms for production forms.
- Keep the static HTML site as a design reference while migrating copy.
