#!/usr/bin/env node
/** Generate Invisio subpages from template structure. Run from repo root. */

import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
export const ROOT = path.resolve(__dirname, "..");

export const NAV_LINKS = {
  programmes: "Programmes.html",
  online: "OnlineProgrammes.html",
  bootcamps: "Bootcamps.html",
  philosophy: "LearningPhilosophy.html",
  facilitation: "Facilitation.html",
  coaching: "Coaching.html",
  insights: "Insights.html",
  articles: "Resources.html",
  history: "OurHistory.html",
  approach: "OurApproach.html",
  team: "Team.html",
  clients: "OurClients.html",
  resources: "Resources.html",
  contact: "Contact.html",
};

const CTA = "\r\n    <section class=\"cta-section\">\r\n      <div class=\"cta-section-bg\" aria-hidden=\"true\"></div>\r\n      <div class=\"wrap\">\r\n        <h2 class=\"headline-large\">What's the next step?</h2>\r\n        <p class=\"body-large\">Reach out to a member of our team to schedule your discovery call.</p>\r\n        <a href=\"Contact.html#contact-form\" class=\"btn btn-filled\">Get in touch today</a>\r\n      </div>\r\n    </section>\r\n";
const FOOTER = "\r\n    <div class=\"footer-logo-bar\">\r\n      <a href=\"Home.html\" aria-label=\"Invisio home\">\r\n        <img src=\"logo.png\" alt=\"Invisio\" width=\"160\" height=\"40\">\r\n      </a>\r\n    </div>\r\n  </main>\r\n\r\n  <a href=\"mailto:hello@invisio.ie\" class=\"fab\" aria-label=\"Email Invisio\">\r\n    <span class=\"material-symbols-rounded\">edit</span>\r\n  </a>\r\n\r\n  <footer>\r\n    <div class=\"wrap footer-email\">\r\n      <a href=\"mailto:hello@invisio.ie\">hello@invisio.ie</a>\r\n    </div>\r\n    <div class=\"wrap footer-grid\">\r\n      <div>\r\n        <p>Training, facilitation and coaching.</p>\r\n      </div>\r\n      <div>\r\n        <h4>Company</h4>\r\n        <ul>\r\n          <li><a href=\"OurHistory.html\">About</a></li>\r\n          <li><a href=\"Team.html\">Team</a></li>\r\n          <li><a href=\"OurClients.html\">Clients</a></li>\r\n        </ul>\r\n      </div>\r\n      <div>\r\n        <h4>Services</h4>\r\n        <ul>\r\n          <li><a href=\"Programmes.html\">Programmes</a></li>\r\n          <li><a href=\"Home.html#faq\">FAQ</a></li>\r\n        </ul>\r\n      </div>\r\n      <div>\r\n        <h4>Contact</h4>\r\n        <ul>\r\n          <li><a href=\"mailto:hello@invisio.ie\">hello@invisio.ie</a></li>\r\n          <li>+353 (0)1 234 5678</li>\r\n          <li>Dublin, Ireland</li>\r\n        </ul>\r\n      </div>\r\n    </div>\r\n    <div class=\"footer-bar\">© 2026 Invisio. All rights reserved.</div>\r\n  </footer>\r\n\r\n  <script src=\"assets/js/invisio.js\"></script>\r\n</body>\r\n</html>\r\n";

export function navPrimary(activeKey) {
  const cur = (key) => (activeKey === key ? ' aria-current="page"' : "");
  const topActive = (...keys) => (keys.includes(activeKey) ? " is-active" : "");
  const L = NAV_LINKS;
  return `        <nav class="nav-primary" aria-label="Primary">
          <div class="nav-item nav-item--has-dropdown">
            <button type="button" class="nav-link nav-trigger${topActive("facilitation", "coaching", "programmes", "online", "bootcamps", "philosophy", "insights", "articles")}" aria-expanded="false" aria-haspopup="true">What we do<span class="nav-chevron material-symbols-rounded" aria-hidden="true">expand_more</span></button>
            <ul class="nav-dropdown" role="menu">
              <li class="nav-dropdown-row nav-dropdown-row--flyout">
                <button type="button" class="nav-dropdown-link nav-flyout-trigger" aria-expanded="false">Learning &amp; Development<span class="material-symbols-rounded nav-chevron-right" aria-hidden="true">chevron_right</span></button>
                <ul class="nav-flyout" role="menu">
                  <li><a href="${L.programmes}" role="menuitem"${cur("programmes")}>Programmes</a></li>
                  <li><a href="${L.online}" role="menuitem"${cur("online")}>Online and Hybrid Programmes</a></li>
                  <li><a href="${L.bootcamps}" role="menuitem"${cur("bootcamps")}>Bootcamps</a></li>
                  <li><a href="${L.philosophy}" role="menuitem"${cur("philosophy")}>Learning Philosophy and Methodology</a></li>
                </ul>
              </li>
              <li><a href="${L.facilitation}" class="nav-dropdown-link" role="menuitem"${cur("facilitation")}>Facilitation</a></li>
              <li><a href="${L.coaching}" class="nav-dropdown-link" role="menuitem"${cur("coaching")}>Coaching</a></li>
              <li class="nav-dropdown-row nav-dropdown-row--flyout">
                <button type="button" class="nav-dropdown-link nav-flyout-trigger" aria-expanded="false">Insights<span class="material-symbols-rounded nav-chevron-right" aria-hidden="true">chevron_right</span></button>
                <ul class="nav-flyout" role="menu">
                  <li><a href="${L.insights}" role="menuitem"${cur("insights")}>What is Insights?</a></li>
                  <li><a href="${L.articles}" role="menuitem"${cur("articles")}>Articles &amp; Brochures</a></li>
                </ul>
              </li>
            </ul>
          </div>
          <div class="nav-item nav-item--has-dropdown">
            <button type="button" class="nav-link nav-trigger${topActive("history", "approach", "team", "clients")}" aria-expanded="false" aria-haspopup="true">Who we are<span class="nav-chevron material-symbols-rounded" aria-hidden="true">expand_more</span></button>
            <ul class="nav-dropdown" role="menu">
              <li><a href="${L.history}" class="nav-dropdown-link" role="menuitem"${cur("history")}>Our History</a></li>
              <li><a href="${L.approach}" class="nav-dropdown-link" role="menuitem"${cur("approach")}>Our Approach</a></li>
              <li><a href="${L.team}" class="nav-dropdown-link" role="menuitem"${cur("team")}>Our Team</a></li>
              <li><a href="${L.clients}" class="nav-dropdown-link" role="menuitem"${cur("clients")}>Our Clients</a></li>
            </ul>
          </div>
          <div class="nav-item">
            <a href="${L.resources}" class="nav-link${topActive("resources")}">Resources</a>
          </div>
          <div class="nav-item">
            <a href="${L.contact}" class="nav-link${topActive("contact")}">Contact</a>
          </div>
        </nav>`;
}

export function navDrawer(activeKey) {
  const cur = (key) => (activeKey === key ? ' aria-current="page"' : "");
  const drawerTop = (key) => (activeKey === key ? " is-active" : "");
  const L = NAV_LINKS;
  const whoOpen = ["history", "approach", "team", "clients"].includes(activeKey) ? " open" : "";
  return `  <nav class="nav-drawer" id="nav-drawer" aria-label="Mobile navigation">
    <details class="nav-drawer-group">
      <summary>What we do</summary>
      <details class="nav-drawer-nested">
        <summary>Learning &amp; Development</summary>
        <div class="nav-drawer-sub">
          <a href="${L.programmes}"${cur("programmes")}>Programmes</a>
          <a href="${L.online}"${cur("online")}>Online and Hybrid Programmes</a>
          <a href="${L.bootcamps}"${cur("bootcamps")}>Bootcamps</a>
          <a href="${L.philosophy}"${cur("philosophy")}>Learning Philosophy and Methodology</a>
        </div>
      </details>
      <a href="${L.facilitation}"${cur("facilitation")}>Facilitation</a>
      <a href="${L.coaching}"${cur("coaching")}>Coaching</a>
      <details class="nav-drawer-nested">
        <summary>Insights</summary>
        <div class="nav-drawer-sub">
          <a href="${L.insights}"${cur("insights")}>What is Insights?</a>
          <a href="${L.articles}"${cur("articles")}>Articles &amp; Brochures</a>
        </div>
      </details>
    </details>
    <details class="nav-drawer-group"${whoOpen}>
      <summary>Who we are</summary>
      <a href="${L.history}"${cur("history")}>Our History</a>
      <a href="${L.approach}"${cur("approach")}>Our Approach</a>
      <a href="${L.team}"${cur("team")}>Our Team</a>
      <a href="${L.clients}"${cur("clients")}>Our Clients</a>
    </details>
    <a href="${L.resources}" class="nav-drawer-top${drawerTop("resources")}">Resources</a>
    <a href="${L.contact}" class="nav-drawer-top${drawerTop("contact")}">Contact</a>
    <a href="Contact.html#contact-form">Let's talk</a>
  </nav>`;
}

export function pageHtml(title, headline, lead, body, activeKey) {
  return `<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>${title} | Invisio</title>
  <link rel="icon" type="image/png" href="fav.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Roboto+Flex:opsz,wght@8..144,400;8..144,500;8..144,700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;1,9..144,500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/invisio.css">
</head>
<body>
  <header class="top-app-bar">
    <div class="wrap inner">
      <a class="brand" href="Home.html" aria-label="Invisio home">
        <img src="logo.png" alt="Invisio" width="160" height="40">
      </a>
      <div class="header-actions">
${navPrimary(activeKey)}
        <a href="Contact.html#contact-form" class="btn btn-filled">Let's talk</a>
        <button type="button" class="icon-btn" id="menu-open" aria-label="Open menu">
          <span class="material-symbols-rounded">menu</span>
        </button>
      </div>
    </div>
  </header>

  <div class="scrim" id="scrim" aria-hidden="true"></div>
${navDrawer(activeKey)}

  <main>
    <section class="hero" aria-labelledby="page-title">
      <div class="wrap">
        <h1 class="display" id="page-title">${headline}</h1>
        <p class="hero-lead">${lead}</p>
      </div>
    </section>

${body}
${CTA}
${FOOTER}
`;
}

const PAGES = [["Programmes.html","Programmes","Programmes","Bespoke learning and development for leaders and teams at every level.","programmes","\r\n    <section class=\"surface-dim page-content\">\r\n      <div class=\"wrap\">\r\n        <div class=\"section-header\">\r\n          <span class=\"overline\">Learning &amp; development</span>\r\n          <h2 class=\"headline-large\" style=\"color: var(--md-on-surface);\">Our programmes</h2>\r\n        </div>\r\n        <div class=\"goals-grid goals-grid--2x2\">\r\n          <article class=\"card goal-card\"><div class=\"card-content\"><div class=\"goal-icon\"><span class=\"material-symbols-rounded\">groups</span></div><div><h3 class=\"title-medium\">Managing your people</h3><p class=\"body-medium\">Leading for Performance, Managing for Performance, Team Management, Coaching for Success, and more.</p></div></div></article>\r\n          <article class=\"card goal-card\"><div class=\"card-content\"><div class=\"goal-icon\"><span class=\"material-symbols-rounded\">person</span></div><div><h3 class=\"title-medium\">Managing yourself</h3><p class=\"body-medium\">Personal effectiveness, resilience, and leadership presence programmes.</p></div></div></article>\r\n          <article class=\"card goal-card\"><div class=\"card-content\"><div class=\"goal-icon\"><span class=\"material-symbols-rounded\">support_agent</span></div><div><h3 class=\"title-medium\">Managing your customers</h3><p class=\"body-medium\">Service excellence, customer care, and effective telephone techniques.</p></div></div></article>\r\n          <article class=\"card goal-card\"><div class=\"card-content\"><div class=\"goal-icon\"><span class=\"material-symbols-rounded\">analytics</span></div><div><h3 class=\"title-medium\">Managing your business</h3><p class=\"body-medium\">Finance for non-financial managers, strategy development, budgeting, and business planning.</p></div></div></article>\r\n        </div>\r\n        <p class=\"body-large\" style=\"margin-top: 32px; max-width: 65ch;\">Programmes are delivered in person, virtually, or hybrid — accredited and non-accredited — tailored to your organisation. See also <a href=\"OnlineProgrammes.html\">online and hybrid programmes</a> and <a href=\"Bootcamps.html\">bootcamps</a>.</p>\r\n      </div>\r\n    </section>"],["OnlineProgrammes.html","Online and Hybrid Programmes","Online and Hybrid Programmes","Learning is a journey — not an event. We design for transfer back into the workplace.","online","\r\n    <section class=\"surface-dim page-content\">\r\n      <div class=\"wrap page-prose\">\r\n        <p class=\"body-large\">We have invested heavily to understand the neuroscience of learning and developed strategies, facilitators, and tools to enable a variety of delivery modes and effective transfer of learning back into the workplace.</p>\r\n        <p>Blended and online learning is something we have delivered for many years with global clients. Irish organisations use our Invisio Learning Platform to extend learning beyond virtual workshops.</p>\r\n        <article class=\"card\" style=\"margin-top: 28px;\">\r\n          <div class=\"card-content\">\r\n            <h2 class=\"title-large\" style=\"color: var(--md-primary); margin: 0 0 12px;\">What we deliver online</h2>\r\n            <ul class=\"body-medium online-deliverables-list\">\r\n              <li>Multi-month Diploma in Leadership &amp; Management</li>\r\n          <li>90-minute workshops such as Leading Remote Teams</li>\r\n          <li>Longer-term development programmes with manager and peer support</li>\r\n          <li>Flipped classroom and syndicate discussion formats</li>\r\n            </ul>\r\n          </div>\r\n        </article>\r\n        <p style=\"margin-top: 28px;\"><a href=\"Programmes.html\" class=\"btn btn-filled-tonal\">View all programmes</a></p>\r\n      </div>\r\n    </section>"],["Bootcamps.html","Bootcamps","Invisio Bootcamps","Intensive, action-oriented development for teams ready to move past the plateau.","bootcamps","\r\n    <section class=\"surface-dim page-content\">\r\n      <div class=\"wrap page-prose\">\r\n        <p class=\"body-large\">Is your team feeling stuck? You have the knowledge, but the doing is the challenge. Bootcamps are intensive programmes designed to break through barriers — skill gaps, mindset shifts, or process roadblocks.</p>\r\n        <p>Bootcamps are for teams who have mastered the basics and want more. We co-create with you, digging into your challenges to drive real progress through focused sessions and micro-learnings.</p>\r\n        <h2>Typical focus areas</h2>\r\n        <ul class=\"body-medium\">\r\n          <li>Performance and project management</li>\r\n          <li>Delegation and accountability</li>\r\n          <li>Financial acumen for managers</li>\r\n          <li>Strategy execution</li>\r\n        </ul>\r\n        <p>Includes weekly activities, surgery clinics, peer accountability, manager reviews, and ongoing learning resources.</p>\r\n      </div>\r\n    </section>"],["LearningPhilosophy.html","Learning Philosophy and Methodology","Learning Philosophy and Methodology","How we design learning that sticks — grounded in neuroscience and real workplace transfer.","philosophy","\r\n    <section class=\"surface-dim page-content\">\r\n      <div class=\"wrap page-prose\">\r\n        <p class=\"body-large\">We use proven methodologies combined with a creative, innovative approach so your people engage and deliver impactful results.</p>\r\n        <h2>Our learning methodology</h2>\r\n        <p>We apply the AGES model and fine-tuned facilitation techniques to in-person, virtual, and blended delivery. Learning is designed to stick — participant journals, manager visibility, and follow-through are built in.</p>\r\n        <h2>Philosophy in practice</h2>\r\n        <ul class=\"body-medium\">\r\n          <li><strong>Engage</strong> — hearts, minds, and hands in every intervention</li>\r\n          <li><strong>Disrupt</strong> — challenge assumptions with neuroscience-backed design</li>\r\n          <li><strong>Action</strong> — focused on organisational results, not a talking shop</li>\r\n          <li><strong>Embed</strong> — support leaders until new ways of working stick</li>\r\n        </ul>\r\n        <p>Whether a two-year leadership programme or a two-hour workshop, understanding how people learn is always part of what we do.</p>\r\n      </div>\r\n    </section>"],["Facilitation.html","Facilitation","Facilitation Services","We design and manage the process so your group can focus on the conversation and reach clear outcomes.","facilitation","\r\n    <section class=\"surface-dim page-content\">\r\n      <div class=\"wrap page-prose\">\r\n        <p class=\"body-large\">Invisio facilitators help groups have productive conversations, reach agreement, and leave with agreed action plans. We hold the process; you own the content.</p>\r\n        <h2>Our facilitation style</h2>\r\n        <p>We keep a clear line of thought around the questions that matter. All opinions count; we protect ideas that might otherwise be lost and help groups explore them fully.</p>\r\n        <p>We bring engagement, relationships, disruption, action, and impact to every event — matching approach to your objectives using ToP, World Café, Open Space, and other methods.</p>\r\n        <h2>Every session includes</h2>\r\n        <ul class=\"body-medium\">\r\n          <li><strong>Opening</strong> — focus and psychological safety</li>\r\n          <li><strong>Divergence</strong> — explore options and widen thinking</li>\r\n          <li><strong>Convergence</strong> — decisions and commitments</li>\r\n          <li><strong>Closing</strong> — wrap-up and inspiration to act</li>\r\n        </ul>\r\n      </div>\r\n    </section>"],["Coaching.html","Coaching","Coaching","Executive, team, and line coaching to build capability and navigate complex challenges.","coaching","\r\n    <section class=\"surface-dim page-content\">\r\n      <div class=\"wrap page-prose\">\r\n        <p class=\"body-large\">Invisio provides executive coaching, team coaching, and coaching integrated with learning programmes — in person or virtually.</p>\r\n        <h2>Team coaching</h2>\r\n        <p>We work with the team as its own entity — surfacing dynamics that help or hinder performance, contracting with the team and leader, and live coaching in the flow of real meetings.</p>\r\n        <h2>Executive &amp; line coaching</h2>\r\n        <p>One-to-one support for senior leaders and managers — building confidence, stakeholder impact, and sustainable behaviour change aligned to your strategy.</p>\r\n        <p>Coaching engagements typically begin with clear objectives, diagnostics where needed, and regular review so progress is visible to the organisation.</p>\r\n      </div>\r\n    </section>"],["Insights.html","What is Insights?","What is Insights?","Custom surveys and mystery customer programmes for continuous quality improvement.","insights","\r\n    <section class=\"surface-dim page-content\">\r\n      <div class=\"wrap page-prose\">\r\n        <p class=\"body-large\">Insights is a suite of custom-designed services including surveys and mystery customers designed for achieving continuous quality improvement.</p>\r\n        <p>We offer quantitative and qualitative assessments so you understand how your operation is performing — an objective measurement system teams can use for improvement.</p>\r\n        <h2>Other Insights services</h2>\r\n        <ul class=\"body-medium\">\r\n          <li>Test calls — digitally recorded and analysed for coaching</li>\r\n          <li>Sales audits — in-depth analysis of sales and marketing activity</li>\r\n          <li>Employee satisfaction surveys</li>\r\n          <li>FOCUS+ — custom evaluation and tracking for mission-critical procedures</li>\r\n        </ul>\r\n        <p><a href=\"Resources.html\">Articles &amp; brochures</a> · <a href=\"Contact.html\">Contact us</a></p>\r\n      </div>\r\n    </section>"],["OurHistory.html","Our History","Our History","Over two decades helping Irish and international organisations unleash the potential of their people.","history","\r\n    <section class=\"surface-dim page-content\">\r\n      <div class=\"wrap page-prose\">\r\n        <p class=\"body-large\">For more than 23 years, Invisio has been one of Ireland's leading providers of learning and development, coaching, facilitation, and employee and customer insights.</p>\r\n        <p>Our expertise lies in facilitation, learning solutions, and coaching for you and your team. We unleash your team's potential to deliver on strategy by engaging hearts, minds, and hands — developing new ways of thinking and working.</p>\r\n        <h2>What guides us</h2>\r\n        <ul class=\"body-medium\">\r\n          <li><strong>Action</strong> — everything we do focuses on results</li>\r\n          <li><strong>Engagement</strong> — agile, high-impact interventions</li>\r\n          <li><strong>Partnership</strong> — we translate theory into your reality on the ground</li>\r\n          <li><strong>Neuroscience</strong> — up to date research on how people learn and perform</li>\r\n        </ul>\r\n        <p>We have worked with over 75,000 people across sectors and locations. <a href=\"OurApproach.html\">Read our approach</a> · <a href=\"Team.html\">Meet the team</a></p>\r\n      </div>\r\n    </section>"],["OurApproach.html","Our Approach","Our Approach","We engage leaders, teams, and individuals to unleash potential through facilitation, learning, and coaching.","approach","\r\n    <section class=\"surface-dim page-content\">\r\n      <div class=\"wrap\">\r\n        <div class=\"section-header\">\r\n          <span class=\"overline\">What we do</span>\r\n          <h2 class=\"headline-large\" style=\"color: var(--md-on-surface);\">The 3DE process</h2>\r\n          <p class=\"body-large\">We understand organisational complexity and focus on agile ways of working to deliver strategy.</p>\r\n        </div>\r\n        <div class=\"goals-grid\">\r\n          <article class=\"card goal-card\"><div class=\"card-content\"><div class=\"goal-icon\"><span class=\"material-symbols-rounded\">bolt</span></div><div><h3 class=\"title-medium\">Disrupt</h3><p class=\"body-medium\">Challenge traditional thinking using neuroscience and your real challenges.</p></div></div></article>\r\n          <article class=\"card goal-card\"><div class=\"card-content\"><div class=\"goal-icon\"><span class=\"material-symbols-rounded\">architecture</span></div><div><h3 class=\"title-medium\">Develop</h3><p class=\"body-medium\">Refine solutions with proven methodologies and creative design.</p></div></div></article>\r\n          <article class=\"card goal-card\"><div class=\"card-content\"><div class=\"goal-icon\"><span class=\"material-symbols-rounded\">rocket_launch</span></div><div><h3 class=\"title-medium\">Deliver</h3><p class=\"body-medium\">Engaging, agile delivery from facilitators who understand your world.</p></div></div></article>\r\n          <article class=\"card goal-card\"><div class=\"card-content\"><div class=\"goal-icon\"><span class=\"material-symbols-rounded\">verified</span></div><div><h3 class=\"title-medium\">Embed</h3><p class=\"body-medium\">Support leaders until new ways of working stick for long-term success.</p></div></div></article>\r\n        </div>\r\n      </div>\r\n    </section>"]];
const CLIENTS_BODY = "\r\n    <section class=\"surface-low page-content\">\r\n      <div class=\"wrap section-header center\">\r\n        <h2 class=\"headline-large\" style=\"color: var(--md-on-surface);\">Some of our clients</h2>\r\n      </div>\r\n      <div class=\"clients-marquee\" aria-label=\"Client logos\">\r\n        <div class=\"clients-track\">\r\n          <div class=\"clients-set\">\r\n            <div class=\"client-logo\"><img src=\"Clients/bc alexion.jpg\" alt=\"Alexion\" loading=\"lazy\"></div>\r\n            <div class=\"client-logo\"><img src=\"Clients/bc danske bank.png\" alt=\"Danske Bank\" loading=\"lazy\"></div>\r\n            <div class=\"client-logo\"><img src=\"Clients/bc depuy synthes.png\" alt=\"DePuy Synthes\" loading=\"lazy\"></div>\r\n            <div class=\"client-logo\"><img src=\"Clients/bc dublin airport authority.png\" alt=\"DAA\" loading=\"lazy\"></div>\r\n            <div class=\"client-logo\"><img src=\"Clients/bc fenergo.jpg\" alt=\"Fenergo\" loading=\"lazy\"></div>\r\n            <div class=\"client-logo\"><img src=\"Clients/bc liberty insurance.png\" alt=\"Liberty Insurance\" loading=\"lazy\"></div>\r\n            <div class=\"client-logo\"><img src=\"Clients/bc matheson.png\" alt=\"Matheson\" loading=\"lazy\"></div>\r\n            <div class=\"client-logo\"><img src=\"Clients/bc noonan.png\" alt=\"Noonan\" loading=\"lazy\"></div>\r\n            <div class=\"client-logo\"><img src=\"Clients/bc ryanair.jpg\" alt=\"Ryanair\" loading=\"lazy\"></div>\r\n            <div class=\"client-logo\"><img src=\"Clients/bc toyota.png\" alt=\"Toyota\" loading=\"lazy\"></div>\r\n            <div class=\"client-logo\"><img src=\"Clients/bg dalata hotel group.png\" alt=\"Dalata\" loading=\"lazy\"></div>\r\n            <div class=\"client-logo\"><img src=\"Clients/bg mufg.png\" alt=\"MUFG\" loading=\"lazy\"></div>\r\n          </div>\r\n          <div class=\"clients-set\" aria-hidden=\"true\">\r\n            <div class=\"client-logo\"><img src=\"Clients/bc alexion.jpg\" alt=\"\" loading=\"lazy\"></div>\r\n            <div class=\"client-logo\"><img src=\"Clients/bc danske bank.png\" alt=\"\" loading=\"lazy\"></div>\r\n            <div class=\"client-logo\"><img src=\"Clients/bc toyota.png\" alt=\"\" loading=\"lazy\"></div>\r\n            <div class=\"client-logo\"><img src=\"Clients/bg mufg.png\" alt=\"\" loading=\"lazy\"></div>\r\n          </div>\r\n        </div>\r\n      </div>\r\n    </section>\r\n    <section class=\"surface-dim page-content\">\r\n      <div class=\"wrap\">\r\n        <div class=\"section-header center\">\r\n          <span class=\"overline\">Testimonials</span>\r\n          <h2 class=\"headline-large\" style=\"color: var(--md-on-surface);\">Kind words from clients</h2>\r\n        </div>\r\n        <div class=\"proof-layout\" style=\"grid-template-columns: 1fr;\">\r\n          <article class=\"card t-card\"><div class=\"card-content\">\r\n            <span class=\"material-symbols-rounded\" style=\"color: var(--md-primary);\">format_quote</span>\r\n            <p class=\"body-medium\" style=\"margin-top: 12px;\">Louise developed a two-day programme for our operations leadership team. The design and facilitation were excellent — critical thinking and momentum together.</p>\r\n            <p class=\"title-medium\" style=\"color: var(--md-primary); margin-top: 16px;\">James Ryan</p>\r\n            <p class=\"body-medium\">CEO, Ammeon</p>\r\n          </div></article>\r\n          <article class=\"card t-card\"><div class=\"card-content\">\r\n            <span class=\"material-symbols-rounded\" style=\"color: var(--md-primary);\">format_quote</span>\r\n            <p class=\"body-medium\" style=\"margin-top: 12px;\">Invisio has worked with many divisions of our hotels on business and strategy development. Diligent, engaging, and realistic with outputs — I would not hesitate to recommend them.</p>\r\n            <p class=\"title-medium\" style=\"color: var(--md-primary); margin-top: 16px;\">Andrew O'Neill</p>\r\n            <p class=\"body-medium\">Group Operations Director, Choice Hotel Group</p>\r\n          </div></article>\r\n        </div>\r\n      </div>\r\n    </section>\"\"\"\r\n\r\n\r\ndef main():\r\n    for filename, title, headline, lead, active, body in PAGES:\r\n        out = ROOT / filename\r\n        out.write_text(page_html(title, headline, lead, body, active), encoding=\"utf-8\")\r\n        print(\"Wrote\", filename)\r\n\r\n    out = ROOT / \"OurClients.html\"\r\n    out.write_text(\r\n        page_html(\"Our Clients\", \"Our Clients\", \"Trusted by organisations across Ireland and beyond.\",\r\n                  \"Long-term partnerships built on results, rigour, and relationships.\", \"clients\", CLIENTS_BODY),\r\n        encoding=\"utf-8\",\r\n    )\r\n    print(\"Wrote OurClients.html\")\r\n\r\n\r\nif __name__ == \"__main__\":\r\n    main()\r";

function main() {
  for (const [filename, title, headline, lead, active, body] of PAGES) {
    const outPath = path.join(ROOT, filename);
    fs.writeFileSync(outPath, pageHtml(title, headline, lead, body, active), "utf8");
    console.log("Wrote", filename);
  }
  const clientsPath = path.join(ROOT, "OurClients.html");
  fs.writeFileSync(
    clientsPath,
    pageHtml(
      "Our Clients",
      "Our Clients",
      "Trusted by organisations across Ireland and beyond.",
      "Long-term partnerships built on results, rigour, and relationships.",
      "clients",
      CLIENTS_BODY
    ),
    "utf8"
  );
  console.log("Wrote OurClients.html");
}

const isMain = process.argv[1] && path.resolve(process.argv[1]) === path.resolve(fileURLToPath(import.meta.url));
if (isMain) main();
