#!/usr/bin/env python3
"""Generate Invisio subpages from template structure. Run from repo root."""

from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

NAV_LINKS = {
    "programmes": "Programmes.html",
    "online": "OnlineProgrammes.html",
    "bootcamps": "Bootcamps.html",
    "philosophy": "LearningPhilosophy.html",
    "facilitation": "Facilitation.html",
    "coaching": "Coaching.html",
    "insights": "Insights.html",
    "history": "OurHistory.html",
    "approach": "OurApproach.html",
    "team": "Team.html",
    "clients": "OurClients.html",
    "resources": "Resources.html",
    "contact": "Contact.html",
}

CTA = """
    <section class="cta-section">
      <div class="cta-section-bg" aria-hidden="true"></div>
      <div class="wrap">
        <h2 class="headline-large">What's the next step?</h2>
        <p class="body-large">Reach out to a member of our team to schedule your discovery call.</p>
        <a href="Contact.html#contact-form" class="btn btn-filled">Get in touch today</a>
      </div>
    </section>
"""

FOOTER = """
  </main>

  <a href="mailto:info@invisio.ie" class="fab" aria-label="Email Invisio">
    <span class="material-symbols-rounded">edit</span>
  </a>

  <footer>
    <div class="wrap footer-email">
      <a href="mailto:info@invisio.ie">info@invisio.ie</a>
    </div>
    <div class="wrap footer-grid">
      <div>
        <p>Training, facilitation and coaching.</p>
      </div>
      <div>
        <h4>Company</h4>
        <ul>
          <li><a href="OurHistory.html">About</a></li>
          <li><a href="Team.html">Team</a></li>
          <li><a href="OurClients.html">Clients</a></li>
        </ul>
      </div>
      <div>
        <h4>Services</h4>
        <ul>
          <li><a href="Programmes.html">Programmes</a></li>
          <li><a href="index.html#faq">FAQ</a></li>
        </ul>
      </div>
      <div>
        <h4>Contact</h4>
        <ul>
          <li><a href="mailto:info@invisio.ie">info@invisio.ie</a></li>
          <li>+353 (0)1 234 5678</li>
          <li>Dublin, Ireland</li>
        </ul>
      </div>
    </div>
    <div class="footer-bar">© 2026 Invisio. All rights reserved.</div>
  </footer>

  <script src="assets/js/invisio.js"></script>
</body>
</html>
"""


def nav_primary(active_key: str) -> str:
    def cur(key: str) -> str:
        return ' aria-current="page"' if active_key == key else ""

    def top_active(*keys) -> str:
        return " is-active" if active_key in keys else ""

    L = NAV_LINKS
    return f"""        <nav class="nav-primary" aria-label="Primary">
          <div class="nav-item nav-item--has-dropdown">
            <button type="button" class="nav-link nav-trigger{top_active('facilitation', 'coaching', 'programmes', 'online', 'bootcamps', 'philosophy', 'insights')}" aria-expanded="false" aria-haspopup="true">What we do<span class="nav-chevron material-symbols-rounded" aria-hidden="true">expand_more</span></button>
            <ul class="nav-dropdown" role="menu">
              <li class="nav-dropdown-row nav-dropdown-row--flyout">
                <button type="button" class="nav-dropdown-link nav-flyout-trigger" aria-expanded="false">Learning &amp; Development<span class="material-symbols-rounded nav-chevron-right" aria-hidden="true">chevron_right</span></button>
                <ul class="nav-flyout" role="menu">
                  <li><a href="{L['programmes']}" role="menuitem"{cur('programmes')}>Programmes</a></li>
                  <li><a href="{L['online']}" role="menuitem"{cur('online')}>Online and Hybrid Programmes</a></li>
                  <li><a href="{L['bootcamps']}" role="menuitem"{cur('bootcamps')}>Bootcamps</a></li>
                  <li><a href="{L['philosophy']}" role="menuitem"{cur('philosophy')}>Learning Philosophy and Methodology</a></li>
                </ul>
              </li>
              <li><a href="{L['facilitation']}" class="nav-dropdown-link" role="menuitem"{cur('facilitation')}>Facilitation</a></li>
              <li><a href="{L['coaching']}" class="nav-dropdown-link" role="menuitem"{cur('coaching')}>Coaching</a></li>
              <li><a href="{L['insights']}" class="nav-dropdown-link" role="menuitem"{cur('insights')}>What is Insights?</a></li>
            </ul>
          </div>
          <div class="nav-item nav-item--has-dropdown">
            <button type="button" class="nav-link nav-trigger{top_active('history', 'approach', 'team', 'clients')}" aria-expanded="false" aria-haspopup="true">Who we are<span class="nav-chevron material-symbols-rounded" aria-hidden="true">expand_more</span></button>
            <ul class="nav-dropdown" role="menu">
              <li><a href="{L['history']}" class="nav-dropdown-link" role="menuitem"{cur('history')}>Our History</a></li>
              <li><a href="{L['approach']}" class="nav-dropdown-link" role="menuitem"{cur('approach')}>Our Approach</a></li>
              <li><a href="{L['team']}" class="nav-dropdown-link" role="menuitem"{cur('team')}>Our Team</a></li>
              <li><a href="{L['clients']}" class="nav-dropdown-link" role="menuitem"{cur('clients')}>Our Clients</a></li>
            </ul>
          </div>
          <div class="nav-item">
            <a href="{L['resources']}" class="nav-link{top_active('resources')}">Resources</a>
          </div>
          <div class="nav-item">
            <a href="{L['contact']}" class="nav-link{top_active('contact')}">Contact</a>
          </div>
        </nav>"""


def nav_drawer(active_key: str) -> str:
    def cur(key: str) -> str:
        return ' aria-current="page"' if active_key == key else ""

    def drawer_top(key: str) -> str:
        return " is-active" if active_key == key else ""

    L = NAV_LINKS
    who_open = ' open' if active_key in ('history', 'approach', 'team', 'clients') else ''
    return f"""  <nav class="nav-drawer" id="nav-drawer" aria-label="Mobile navigation">
    <details class="nav-drawer-group">
      <summary>What we do</summary>
      <details class="nav-drawer-nested">
        <summary>Learning &amp; Development</summary>
        <div class="nav-drawer-sub">
          <a href="{L['programmes']}"{cur('programmes')}>Programmes</a>
          <a href="{L['online']}"{cur('online')}>Online and Hybrid Programmes</a>
          <a href="{L['bootcamps']}"{cur('bootcamps')}>Bootcamps</a>
          <a href="{L['philosophy']}"{cur('philosophy')}>Learning Philosophy and Methodology</a>
        </div>
      </details>
      <a href="{L['facilitation']}"{cur('facilitation')}>Facilitation</a>
      <a href="{L['coaching']}"{cur('coaching')}>Coaching</a>
      <a href="{L['insights']}"{cur('insights')}>What is Insights?</a>
    </details>
    <details class="nav-drawer-group"{who_open}>
      <summary>Who we are</summary>
      <a href="{L['history']}"{cur('history')}>Our History</a>
      <a href="{L['approach']}"{cur('approach')}>Our Approach</a>
      <a href="{L['team']}"{cur('team')}>Our Team</a>
      <a href="{L['clients']}"{cur('clients')}>Our Clients</a>
    </details>
    <a href="{L['resources']}" class="nav-drawer-top{drawer_top('resources')}">Resources</a>
    <a href="{L['contact']}" class="nav-drawer-top{drawer_top('contact')}">Contact</a>
    <a href="Contact.html#contact-form">Let's talk</a>
  </nav>"""


def page_html(title: str, headline: str, lead: str, body: str, active_key: str) -> str:
    return f"""<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{title} | Invisio</title>
  <link rel="icon" type="image/png" href="fav.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;0,900;1,400;1,700&family=Source+Serif+4:opsz,wght@8..60,400;8..60,600;8..60,700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/invisio.css">
</head>
<body>
  <header class="top-app-bar">
    <div class="wrap inner">
      <a class="brand" href="index.html" aria-label="Invisio home">
        <img src="logo.png" alt="Invisio" width="160" height="40">
      </a>
      <div class="header-actions">
{nav_primary(active_key)}
        <a href="Contact.html#contact-form" class="btn btn-filled">Let's talk</a>
        <button type="button" class="icon-btn" id="menu-open" aria-label="Open menu">
          <span class="material-symbols-rounded">menu</span>
        </button>
      </div>
    </div>
  </header>

  <div class="scrim" id="scrim" aria-hidden="true"></div>
{nav_drawer(active_key)}

  <main>
    <section class="hero" aria-labelledby="page-title">
      <div class="wrap">
        <h1 class="display" id="page-title">{headline}</h1>
        <p class="hero-lead">{lead}</p>
      </div>
    </section>

{body}
{CTA}
{FOOTER}
"""


PAGES = [
    ("Programmes.html", "Programmes", "Programmes", "Bespoke learning and development for leaders and teams at every level.",
     "programmes", """
    <section class="surface-dim page-content">
      <div class="wrap">
        <div class="section-header">
          <span class="overline">Learning &amp; development</span>
          <h2 class="headline-large" style="color: var(--md-on-surface);">Our programmes</h2>
        </div>
        <div class="goals-grid goals-grid--2x2">
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">groups</span></div><div><h3 class="title-medium">Managing your people</h3><p class="body-medium">Leading for Performance, Managing for Performance, Team Management, Coaching for Success, and more.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">person</span></div><div><h3 class="title-medium">Managing yourself</h3><p class="body-medium">Personal effectiveness, resilience, and leadership presence programmes.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">support_agent</span></div><div><h3 class="title-medium">Managing your customers</h3><p class="body-medium">Service excellence, customer care, and effective telephone techniques.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">analytics</span></div><div><h3 class="title-medium">Managing your business</h3><p class="body-medium">Finance for non-financial managers, strategy development, budgeting, and business planning.</p></div></div></article>
        </div>
        <p class="body-large" style="margin-top: 32px; max-width: 65ch;">Programmes are delivered in person, virtually, or hybrid — accredited and non-accredited — tailored to your organisation. See also <a href="OnlineProgrammes.html">online and hybrid programmes</a> and <a href="Bootcamps.html">bootcamps</a>.</p>
      </div>
    </section>"""),
    ("OnlineProgrammes.html", "Online and Hybrid Programmes", "Online and Hybrid Programmes",
     "Learning is a journey — not an event. We design for transfer back into the workplace.",
     "online", """
    <section class="surface-dim page-content">
      <div class="wrap page-prose">
        <p class="body-large">We have invested heavily to understand the neuroscience of learning and developed strategies, facilitators, and tools to enable a variety of delivery modes and effective transfer of learning back into the workplace.</p>
        <p>Blended and online learning is something we have delivered for many years with global clients. Irish organisations use our Invisio Learning Platform to extend learning beyond virtual workshops.</p>
        <article class="card" style="margin-top: 28px;">
          <div class="card-content">
            <h2 class="title-large" style="color: var(--md-primary); margin: 0 0 12px;">What we deliver online</h2>
            <ul class="body-medium online-deliverables-list">
              <li>Multi-month Diploma in Leadership &amp; Management</li>
              <li>90-minute workshops such as Leading Remote Teams</li>
              <li>Longer-term development programmes with manager and peer support</li>
              <li>Flipped classroom and syndicate discussion formats</li>
            </ul>
          </div>
        </article>
        <p style="margin-top: 28px;"><a href="Programmes.html" class="btn btn-filled-tonal">View all programmes</a></p>
      </div>
    </section>"""),
    ("Bootcamps.html", "Bootcamps", "Invisio Bootcamps",
     "Intensive, action-oriented development for teams ready to move past the plateau.",
     "bootcamps", """
    <section class="surface-dim page-content">
      <div class="wrap page-prose">
        <p class="body-large">Is your team feeling stuck? You have the knowledge, but the doing is the challenge. Bootcamps are intensive programmes designed to break through barriers — skill gaps, mindset shifts, or process roadblocks.</p>
        <p>Bootcamps are for teams who have mastered the basics and want more. We co-create with you, digging into your challenges to drive real progress through focused sessions and micro-learnings.</p>
        <article class="card" style="margin-top: 28px;">
          <div class="card-content">
            <h2 class="title-large" style="color: var(--md-primary); margin: 0 0 12px;">Typical focus areas</h2>
            <ul class="body-medium online-deliverables-list">
              <li>Performance and project management</li>
              <li>Delegation and accountability</li>
              <li>Financial acumen for managers</li>
              <li>Strategy execution</li>
            </ul>
            <p class="body-medium" style="margin: 16px 0 0;">Includes weekly activities, surgery clinics, peer accountability, manager reviews, and ongoing learning resources.</p>
          </div>
        </article>
      </div>
    </section>"""),
    ("LearningPhilosophy.html", "Learning Philosophy and Methodology", "Learning Philosophy and Methodology",
     "How we design learning that sticks — grounded in neuroscience and real workplace transfer.",
     "philosophy", """
    <section class="surface-dim page-content">
      <div class="wrap">
        <div class="section-header center">
          <span class="overline">Learning philosophy</span>
          <p class="body-large">We use proven methodologies combined with a creative, innovative approach so your people engage and deliver impactful results.</p>
        </div>
        <article class="card philosophy-methodology-card">
          <div class="card-content philosophy-feature">
            <span class="material-symbols-rounded philosophy-feature-icon" aria-hidden="true">neurology</span>
            <div>
              <h2 class="title-large" style="color: var(--md-primary); margin: 0 0 12px;">Our learning methodology</h2>
              <p class="body-medium" style="margin: 0;">We apply the <strong>AGES model</strong> and fine-tuned facilitation techniques to in-person, virtual, and blended delivery. Learning is designed to stick — participant journals, manager visibility, and follow-through are built into every programme.</p>
            </div>
          </div>
        </article>
        <div class="section-header center" style="margin-top: 48px;">
          <span class="overline">In practice</span>
          <h2 class="headline-large" style="color: var(--md-on-surface);">Philosophy in practice</h2>
        </div>
        <div class="goals-grid goals-grid--2x2">
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">favorite</span></div><div><h3 class="title-medium">Engage</h3><p class="body-medium">Hearts, minds, and hands in every intervention — not passive attendance.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">bolt</span></div><div><h3 class="title-medium">Disrupt</h3><p class="body-medium">Challenge assumptions with neuroscience-backed design that shifts thinking.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">flag</span></div><div><h3 class="title-medium">Action</h3><p class="body-medium">Focused on organisational results — we are not a talking shop.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">verified</span></div><div><h3 class="title-medium">Embed</h3><p class="body-medium">Support leaders until new ways of working stick for the long term.</p></div></div></article>
        </div>
        <p class="body-large philosophy-closing">Whether a two-year leadership programme or a two-hour workshop, understanding how people learn is always part of what we do.</p>
      </div>
    </section>"""),
    ("Facilitation.html", "Facilitation", "Facilitation Services",
     "We design and manage the process so your group can focus on the conversation and reach clear outcomes.",
     "facilitation", """
    <section class="surface-dim page-content">
      <div class="wrap">
        <div class="section-header center">
          <span class="overline">Facilitation</span>
          <p class="body-large">Invisio facilitators help groups have productive conversations, reach agreement, and leave with agreed action plans. We hold the process; you own the content.</p>
        </div>
        <article class="card philosophy-methodology-card">
          <div class="card-content philosophy-feature">
            <span class="material-symbols-rounded philosophy-feature-icon" aria-hidden="true">forum</span>
            <div>
              <h2 class="title-large" style="color: var(--md-primary); margin: 0 0 12px;">Our facilitation style</h2>
              <p class="body-medium" style="margin: 0 0 12px;">We keep a clear line of thought around the questions that matter. All opinions count; we protect ideas that might otherwise be lost and help groups explore them fully.</p>
              <p class="body-medium" style="margin: 0 0 16px;">We bring engagement, relationships, disruption, action, and impact to every event — matching the approach to your objectives.</p>
              <div class="facilitation-methods" aria-label="Methods we use">
                <span class="chip">ToP</span>
                <span class="chip">World Café</span>
                <span class="chip">Open Space</span>
                <span class="chip chip-assist">And more</span>
              </div>
            </div>
          </div>
        </article>
        <div class="section-header center" style="margin-top: 48px;">
          <span class="overline">The framework</span>
          <h2 class="headline-large" style="color: var(--md-on-surface);">Every session includes</h2>
          <p class="body-large">Whether two hours or two days, our facilitated events follow four essential phases.</p>
        </div>
        <div class="goals-grid goals-grid--2x2">
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">door_open</span></div><div><h3 class="title-medium">Opening</h3><p class="body-medium">Set focus, build psychological safety, and align the group on the task at hand.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">call_split</span></div><div><h3 class="title-medium">Divergence</h3><p class="body-medium">Explore options, widen thinking, and surface ideas before decisions are made.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">merge</span></div><div><h3 class="title-medium">Convergence</h3><p class="body-medium">Facilitate decisions, priorities, and commitments the group can stand behind.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">task_alt</span></div><div><h3 class="title-medium">Closing</h3><p class="body-medium">Wrap up loose ends and inspire clear next steps and ownership to act.</p></div></div></article>
        </div>
      </div>
    </section>"""),
    ("Coaching.html", "Coaching", "Coaching",
     "Executive, team, and line coaching to build capability and navigate complex challenges.",
     "coaching", """
    <section class="surface-dim page-content">
      <div class="wrap">
        <div class="section-header center">
          <span class="overline">Coaching</span>
          <p class="body-large">Invisio provides executive coaching, team coaching, and coaching integrated with learning programmes — in person or virtually.</p>
          <div class="facilitation-methods" style="justify-content: center; margin-top: 20px;" aria-label="Coaching formats">
            <span class="chip">Executive</span>
            <span class="chip">Team</span>
            <span class="chip">Line managers</span>
            <span class="chip chip-assist">In person or virtual</span>
          </div>
        </div>
        <div class="goals-grid goals-grid--2x2 coaching-types-grid">
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">groups</span></div><div><h3 class="title-medium">Team coaching</h3><p class="body-medium">We work with the team as its own entity — surfacing dynamics that help or hinder performance, contracting with the team and leader, and live coaching in the flow of real meetings.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">workspace_premium</span></div><div><h3 class="title-medium">Executive &amp; line coaching</h3><p class="body-medium">One-to-one support for senior leaders and managers — building confidence, stakeholder impact, and sustainable behaviour change aligned to your strategy.</p></div></div></article>
        </div>
        <article class="card philosophy-methodology-card">
          <div class="card-content philosophy-feature">
            <span class="material-symbols-rounded philosophy-feature-icon" aria-hidden="true">handshake</span>
            <div>
              <h2 class="title-large" style="color: var(--md-primary); margin: 0 0 12px;">How engagements work</h2>
              <p class="body-medium" style="margin: 0 0 16px;">Coaching begins with clear objectives agreed with you and the organisation. We use diagnostics where needed, then regular review so progress stays visible and accountable.</p>
              <div class="facilitation-methods" aria-label="Engagement steps">
                <span class="chip">Contract</span>
                <span class="chip">Diagnose</span>
                <span class="chip">Coach live</span>
                <span class="chip">Review &amp; embed</span>
              </div>
            </div>
          </div>
        </article>
      </div>
    </section>"""),
    ("Insights.html", "What is Insights?", "What is Insights?",
     "Custom surveys and mystery customer programmes for continuous quality improvement.",
     "insights", """
    <section class="surface-dim page-content">
      <div class="wrap">
        <div class="section-header center">
          <span class="overline">Insights</span>
          <p class="body-large">Insights is a suite of custom-designed services including surveys and mystery customers designed for achieving continuous quality improvement.</p>
        </div>
        <article class="card philosophy-methodology-card">
          <div class="card-content philosophy-feature">
            <span class="material-symbols-rounded philosophy-feature-icon" aria-hidden="true">insights</span>
            <div>
              <h2 class="title-large" style="color: var(--md-primary); margin: 0 0 12px;">What is Insights?</h2>
              <p class="body-medium" style="margin: 0 0 16px;">We offer quantitative and qualitative assessments so you understand how your operation is performing — an objective measurement system teams can use for continuous improvement.</p>
              <div class="facilitation-methods" aria-label="Assessment types">
                <span class="chip">Mystery customer</span>
                <span class="chip">Surveys</span>
                <span class="chip">Qualitative</span>
                <span class="chip">Quantitative</span>
              </div>
            </div>
          </div>
        </article>
        <div class="section-header center" style="margin-top: 48px;">
          <span class="overline">Our services</span>
          <h2 class="headline-large" style="color: var(--md-on-surface);">Other Insights services</h2>
        </div>
        <div class="goals-grid goals-grid--2x2">
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">call</span></div><div><h3 class="title-medium">Test calls</h3><p class="body-medium">Digitally recorded and analysed to support coaching and quality standards in customer-facing teams.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">query_stats</span></div><div><h3 class="title-medium">Sales audits</h3><p class="body-medium">In-depth analysis of sales and marketing activity to identify gaps and opportunities.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">sentiment_satisfied</span></div><div><h3 class="title-medium">Employee satisfaction</h3><p class="body-medium">Surveys designed to capture honest feedback and drive meaningful workplace improvement.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">track_changes</span></div><div><h3 class="title-medium">FOCUS+</h3><p class="body-medium">Custom evaluation and tracking for mission-critical procedures across your operation.</p></div></div></article>
        </div>
        <p class="body-large philosophy-closing insights-links">
          <a href="Resources.html" class="btn btn-filled-tonal">Articles &amp; brochures</a>
          <a href="Contact.html" class="btn btn-text">Contact us</a>
        </p>
      </div>
    </section>"""),
    ("OurHistory.html", "Our History", "Our History",
     "Over two decades helping Irish and international organisations unleash the potential of their people.",
     "history", """
    <section class="surface-dim page-content">
      <div class="wrap">
        <div class="section-header center">
          <span class="overline">Who we are</span>
          <p class="body-large">For more than 23 years, Invisio has been one of Ireland's leading providers of learning and development, coaching, facilitation, and employee and customer insights.</p>
        </div>
        <article class="card philosophy-methodology-card">
          <div class="card-content philosophy-feature">
            <span class="material-symbols-rounded philosophy-feature-icon" aria-hidden="true">history</span>
            <div>
              <h2 class="title-large" style="color: var(--md-primary); margin: 0 0 12px;">Our story</h2>
              <p class="body-medium" style="margin: 0 0 16px;">Our expertise lies in facilitation, learning solutions, and coaching for you and your team. We unleash your team's potential to deliver on strategy by engaging hearts, minds, and hands — developing new ways of thinking and working.</p>
              <div class="facilitation-methods" aria-label="Core services">
                <span class="chip">Learning &amp; development</span>
                <span class="chip">Facilitation</span>
                <span class="chip">Coaching</span>
                <span class="chip">Insights</span>
              </div>
            </div>
          </div>
        </article>
        <div class="section-header center" style="margin-top: 48px;">
          <span class="overline">Principles</span>
          <h2 class="headline-large" style="color: var(--md-on-surface);">What guides us</h2>
        </div>
        <div class="goals-grid goals-grid--2x2">
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">flag</span></div><div><h3 class="title-medium">Action</h3><p class="body-medium">Everything we do focuses on results — practical change you can see in performance and behaviour.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">campaign</span></div><div><h3 class="title-medium">Engagement</h3><p class="body-medium">Agile, high-impact interventions that bring people with you rather than leaving them behind.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">handshake</span></div><div><h3 class="title-medium">Partnership</h3><p class="body-medium">We translate theory into your reality on the ground, working alongside your leaders and teams.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">psychology</span></div><div><h3 class="title-medium">Neuroscience</h3><p class="body-medium">Up-to-date research on how people learn and perform, applied in ways that stick.</p></div></div></article>
        </div>
        <article class="card philosophy-methodology-card" style="margin-top: 32px;">
          <div class="card-content philosophy-feature">
            <span class="material-symbols-rounded philosophy-feature-icon" aria-hidden="true">groups</span>
            <div>
              <h2 class="title-large" style="color: var(--md-primary); margin: 0 0 12px;">75,000+ people</h2>
              <p class="body-medium" style="margin: 0;">We have worked with over 75,000 people across sectors and locations — from Irish organisations to international teams.</p>
            </div>
          </div>
        </article>
        <p class="body-large philosophy-closing insights-links">
          <a href="OurApproach.html" class="btn btn-filled-tonal">Read our approach</a>
          <a href="Team.html" class="btn btn-text">Meet the team</a>
        </p>
      </div>
    </section>"""),
    ("OurApproach.html", "Our Approach", "Our Approach",
     "We engage leaders, teams, and individuals to unleash potential through facilitation, learning, and coaching.",
     "approach", """
    <section class="surface-dim page-content">
      <div class="wrap">
        <div class="section-header center">
          <span class="overline">Our approach</span>
          <p class="body-large">We engage leaders, teams, and individuals to unleash potential — combining facilitation, learning, and coaching so strategy becomes behaviour on the ground.</p>
        </div>
        <article class="card philosophy-methodology-card">
          <div class="card-content philosophy-feature">
            <span class="material-symbols-rounded philosophy-feature-icon" aria-hidden="true">hub</span>
            <div>
              <h2 class="title-large" style="color: var(--md-primary); margin: 0 0 12px;">How we work with you</h2>
              <p class="body-medium" style="margin: 0 0 16px;">We understand organisational complexity and focus on agile ways of working to deliver strategy — partnering with you from diagnosis through to embedded change.</p>
              <div class="facilitation-methods" aria-label="Engagement focus">
                <span class="chip">Leaders</span>
                <span class="chip">Teams</span>
                <span class="chip">Individuals</span>
                <span class="chip chip-assist">Agile delivery</span>
              </div>
            </div>
          </div>
        </article>
        <div class="section-header center" style="margin-top: 48px;">
          <span class="overline">Methodology</span>
          <h2 class="headline-large" style="color: var(--md-on-surface);">The 3DE process</h2>
          <p class="body-large">Disrupt, Develop, Deliver, and Embed — a proven cycle for lasting organisational impact.</p>
        </div>
        <div class="goals-grid goals-grid--2x2">
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">bolt</span></div><div><h3 class="title-medium">Disrupt</h3><p class="body-medium">Challenge traditional thinking using neuroscience and your real challenges.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">architecture</span></div><div><h3 class="title-medium">Develop</h3><p class="body-medium">Refine solutions with proven methodologies and creative design.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">rocket_launch</span></div><div><h3 class="title-medium">Deliver</h3><p class="body-medium">Engaging, agile delivery from facilitators who understand your world.</p></div></div></article>
          <article class="card goal-card"><div class="card-content"><div class="goal-icon"><span class="material-symbols-rounded">verified</span></div><div><h3 class="title-medium">Embed</h3><p class="body-medium">Support leaders until new ways of working stick for long-term success.</p></div></div></article>
        </div>
        <p class="body-large philosophy-closing insights-links">
          <a href="OurHistory.html" class="btn btn-filled-tonal">Our history</a>
          <a href="Team.html" class="btn btn-text">Meet the team</a>
        </p>
      </div>
    </section>"""),
]

# OurClients - special body with logos
CLIENTS_BODY = """
    <section class="surface-low page-content">
      <div class="wrap clients-page-intro">
        <div class="section-header center">
          <span class="overline">Partnerships</span>
          <h2 class="headline-large" style="color: var(--md-on-surface);">Organisations we work with</h2>
          <p class="body-large">Long-term partnerships built on results, rigour, and relationships — across Ireland and internationally.</p>
        </div>
        <div class="clients-grid" aria-label="Client organisations">
          <div class="client-logo"><img src="Clients/bc alexion.jpg" alt="Alexion" loading="lazy" width="110" height="40"></div>
          <div class="client-logo"><img src="Clients/bc danske bank.png" alt="Danske Bank" loading="lazy" width="110" height="40"></div>
          <div class="client-logo"><img src="Clients/bc depuy synthes.png" alt="DePuy Synthes" loading="lazy" width="110" height="40"></div>
          <div class="client-logo"><img src="Clients/bc dublin airport authority.png" alt="Dublin Airport Authority" loading="lazy" width="110" height="40"></div>
          <div class="client-logo"><img src="Clients/bc fenergo.jpg" alt="Fenergo" loading="lazy" width="110" height="40"></div>
          <div class="client-logo"><img src="Clients/bc liberty insurance.png" alt="Liberty Insurance" loading="lazy" width="110" height="40"></div>
          <div class="client-logo"><img src="Clients/bc matheson.png" alt="Matheson" loading="lazy" width="110" height="40"></div>
          <div class="client-logo"><img src="Clients/bc noonan.png" alt="Noonan" loading="lazy" width="110" height="40"></div>
          <div class="client-logo"><img src="Clients/bc ryanair.jpg" alt="Ryanair" loading="lazy" width="110" height="40"></div>
          <div class="client-logo"><img src="Clients/bc sherry-fitzgerald.jpg" alt="Sherry FitzGerald" loading="lazy" width="110" height="40"></div>
          <div class="client-logo"><img src="Clients/bc sky handling partner.png" alt="Sky Handling Partner" loading="lazy" width="110" height="40"></div>
          <div class="client-logo"><img src="Clients/bc st patricks hospital.jpg" alt="St Patrick's Hospital" loading="lazy" width="110" height="40"></div>
          <div class="client-logo"><img src="Clients/bc toyota.png" alt="Toyota" loading="lazy" width="110" height="40"></div>
          <div class="client-logo"><img src="Clients/bg dalata hotel group.png" alt="Dalata Hotel Group" loading="lazy" width="110" height="40"></div>
          <div class="client-logo"><img src="Clients/bg mufg.png" alt="MUFG" loading="lazy" width="110" height="40"></div>
        </div>
      </div>
    </section>
    <section class="surface-dim page-content">
      <div class="wrap">
        <div class="section-header center">
          <span class="overline">Testimonials</span>
          <h2 class="headline-large" style="color: var(--md-on-surface);">Kind words from clients</h2>
        </div>
        <div class="quote-carousel" id="quote-carousel" aria-roledescription="carousel" aria-label="Featured client quotes">
          <div class="quote-viewport">
            <div class="quote-track" id="quote-track">
              <article class="quote-slide" aria-hidden="false">
                <div class="quote-elevated">
                  <span class="material-symbols-rounded" style="color: var(--md-primary); font-size: 32px;">format_quote</span>
                  <blockquote>
                    Within a month, our line managers were handling difficult conversations with far more
                    confidence. It felt supportive, not corporate.
                  </blockquote>
                  <img class="avatar" src="https://i.pravatar.cc/112?img=5" alt="" width="56" height="56">
                  <p class="title-medium" style="color: var(--md-primary);">Head of HR</p>
                  <p class="body-medium">Financial services · Dublin</p>
                </div>
              </article>
              <article class="quote-slide" aria-hidden="true">
                <div class="quote-elevated">
                  <span class="material-symbols-rounded" style="color: var(--md-primary); font-size: 32px;">format_quote</span>
                  <blockquote>
                    They took time to understand our culture first. Meetings got shorter and decisions clearer.
                  </blockquote>
                  <img class="avatar" src="https://i.pravatar.cc/112?img=32" alt="" width="56" height="56">
                  <p class="title-medium" style="color: var(--md-primary);">Programme lead</p>
                  <p class="body-medium">Public sector · Ireland</p>
                </div>
              </article>
              <article class="quote-slide" aria-hidden="true">
                <div class="quote-elevated">
                  <span class="material-symbols-rounded" style="color: var(--md-primary); font-size: 32px;">format_quote</span>
                  <blockquote>
                    Invisio facilitated our leadership programme with clarity and energy. Participants left with
                    tools they still use today.
                  </blockquote>
                  <img class="quote-logo" src="Clients/bc toyota.png" alt="Toyota" width="100" height="28">
                  <p class="title-medium" style="color: var(--md-primary);">Learning &amp; development lead</p>
                  <p class="body-medium">Toyota Ireland</p>
                </div>
              </article>
            </div>
          </div>
          <div class="quote-dots" role="tablist" aria-label="Choose a quote">
            <button type="button" class="quote-dot is-active" role="tab" aria-selected="true" aria-label="Quote 1 of 3" data-index="0"></button>
            <button type="button" class="quote-dot" role="tab" aria-selected="false" aria-label="Quote 2 of 3" data-index="1"></button>
            <button type="button" class="quote-dot" role="tab" aria-selected="false" aria-label="Quote 3 of 3" data-index="2"></button>
          </div>
        </div>
      </div>
    </section>"""


def main():
    for filename, title, headline, lead, active, body in PAGES:
        out = ROOT / filename
        out.write_text(page_html(title, headline, lead, body, active), encoding="utf-8")
        print("Wrote", filename)

    out = ROOT / "OurClients.html"
    out.write_text(
        page_html("Our Clients", "Our Clients", "Trusted by organisations across Ireland and beyond.",
                  "Long-term partnerships built on results, rigour, and relationships.", "clients", CLIENTS_BODY),
        encoding="utf-8",
    )
    print("Wrote OurClients.html")


if __name__ == "__main__":
    main()
