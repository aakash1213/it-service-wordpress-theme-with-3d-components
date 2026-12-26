<?php
/**
 * Seed content added in theme v3: Portfolio and Careers pages, job posts, partners.
 * Loaded only by the importer. Existing items are never overwritten unless "overwrite" is ticked.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

$sc = static function ( $code ) {
	return "<!-- wp:shortcode -->\n" . trim( $code ) . "\n<!-- /wp:shortcode -->\n\n";
};

$pages = array(
	'portfolio' => array(
		'title'     => 'Portfolio',
		'kicker'    => 'Our work',
		'subtitle'  => 'Shopify stores, e-commerce platforms, business websites and travel portals we have designed and built for brands in India and around the world.',
		'seo_title' => 'Portfolio: Shopify, E-commerce & Website Projects | EvoloTech Pune',
		'seo_desc'  => 'See Shopify stores, e-commerce websites, business websites and travel portals built by EvoloTech Software, Pune, for brands in India and worldwide.',
		'schema'    => 'CollectionPage',
		'content'   => $sc( '[evt_stats]
25+ | Websites & stores delivered
10+ | Shopify e-commerce stores
20+ | Industries served
[evt_company field="years"]+ | Years of delivery
[/evt_stats]' )
			. $sc( '[evt_portfolio kicker="Client projects" title="Websites and stores we are proud of" highlight="proud of" intro="Filter by category and open any project to see the live site." align="center"]' )
			. $sc( '[evt_features kicker="What clients get" title="Every project includes" align="center" columns="3" bg="alt"]
gauge | Fast, mobile-first build | Optimised for Core Web Vitals and real mobile networks.
search | SEO & GEO foundations | Clean structure, schema and AI-search friendly content.
shield | Secure & maintainable | Updated platforms, backups and documented code.
[/evt_features]' )
			. $sc( '[evt_cta title="Want your project in this list?" highlight="your project" text="Tell us what you want to build. Free consultation and a clear estimate within one working day."]' ),
	),
	'careers'   => array(
		'title'     => 'Careers',
		'kicker'    => 'Join EvoloTech',
		'subtitle'  => 'Build Shopify stores, AI agents and software used by real businesses. Grow fast with a friendly team in Pune.',
		'seo_title' => 'Careers at EvoloTech Software, Pune | Jobs in Shopify, AI & Development',
		'seo_desc'  => 'Explore jobs at EvoloTech Software, Pune: Shopify, full-stack, AI, design and marketing roles. Apply online with your resume and LinkedIn profile.',
		'faqs'      => array(
			array( 'q' => 'How do I apply for a job at EvoloTech?', 'a' => 'Open the job you are interested in, fill in the application form with your details and LinkedIn profile, attach your resume (PDF, DOC or DOCX up to 5 MB) and submit. You will receive a confirmation email.' ),
			array( 'q' => 'What does the hiring process look like?', 'a' => 'Application review, a short introductory call, a practical skills round relevant to the role, a final discussion with the team lead, and then an offer. Most processes finish within two to three weeks.' ),
			array( 'q' => 'Do you hire freshers and interns?', 'a' => 'Yes. We regularly hire interns and freshers with strong fundamentals and a portfolio of personal or academic projects.' ),
			array( 'q' => 'Can I apply if there is no matching opening?', 'a' => 'Yes. Choose "General application" in the form and we will contact you when a suitable role opens.' ),
		),
		'content'   => $sc( '[evt_split media="globe" kicker="Life at EvoloTech" title="Do the best work of your career" highlight="best work"]We are a Pune-based team building Shopify stores, AI chatbots and voice agents, WhatsApp automation and business software for clients in India and worldwide.

You will work directly with clients, ship real products every month and learn modern tools, from Shopify Functions and React to large language models.

<ul class="check-list"><li>Work on live projects from week one</li><li>Mentoring from senior developers and designers</li><li>Regular knowledge-sharing and code reviews</li><li>Modern stack: Shopify, React, Laravel and AI</li></ul>[/evt_split]' )
			. $sc( '[evt_bento kicker="Why join us" title="Perks and growth" highlight="growth" align="center" bg="alt"]
rocket | Grow fast | Real responsibility early and clear feedback on your work. | big |
graduation | Learn every week | Mentoring, code reviews and knowledge-sharing sessions. | normal |
layers | Modern stack | Shopify, React, Laravel, cloud and AI tools. | normal |
target | Real impact | Ship work used by real businesses and their customers. | normal |
users | Friendly team | Small teams, no bureaucracy, open doors. | normal |
[/evt_bento]' )
			. $sc( '[evt_jobs id="open-roles" kicker="Open positions" title="Find your role" highlight="your role" align="center"]' )
			. $sc( '[evt_process kicker="Hiring process" title="How we hire" align="center" bg="alt"]
Apply online | Submit the form with your resume and LinkedIn profile.
Intro call | A 20-minute call to understand your goals and experience.
Skills round | A practical task or technical discussion for your role.
Team discussion | Meet your team lead and future teammates.
Offer | Clear offer letter and a friendly onboarding plan.
[/evt_process]' )
			. $sc( '[evt_section id="general-application" kicker="Apply" title="Send your application" align="center" width="narrow"][evt_job_form title="" text="Choose an open role, or send a general application for future openings."][/evt_section]' )
			. $sc( '[evt_faq source="page" kicker="FAQs" title="Careers questions"]' ),
	),
);

$jobs = array(
	array(
		'slug'  => 'shopify-developer',
		'title' => 'Shopify Developer (Liquid & Online Store 2.0)',
		'dept'  => 'Engineering',
		'meta'  => array( '_evt_job_location' => 'Pune (Kasba Peth)', '_evt_job_type' => 'FULL_TIME', '_evt_job_mode' => 'hybrid', '_evt_job_experience' => '2–4 years', '_evt_job_openings' => 2, '_evt_job_skills' => 'Shopify, Liquid, Online Store 2.0, JavaScript, HTML, CSS, Shopify Functions, GraphQL Admin API' ),
		'excerpt' => 'Build and optimise custom Shopify and Shopify Plus stores, themes and apps for D2C brands.',
		'content' => '<h2>About the role</h2><p>You will build custom Shopify themes, sections and integrations for growing D2C brands, and help make their stores fast and search-friendly.</p><h2>What you will do</h2><ul><li>Develop custom Online Store 2.0 themes and sections</li><li>Optimise speed and Core Web Vitals</li><li>Integrate apps, payments and third-party APIs</li><li>Implement product schema and SEO/GEO improvements</li></ul><h2>What we are looking for</h2><ul><li>2+ years of hands-on Shopify Liquid development</li><li>Strong JavaScript, HTML and CSS</li><li>Experience with the Shopify CLI and Git</li><li>Bonus: Shopify Functions, Hydrogen or app development</li></ul>',
	),
	array(
		'slug'  => 'full-stack-developer-php-react',
		'title' => 'Full Stack Developer (PHP/Laravel & React)',
		'dept'  => 'Engineering',
		'meta'  => array( '_evt_job_location' => 'Pune (Kasba Peth)', '_evt_job_type' => 'FULL_TIME', '_evt_job_mode' => 'onsite', '_evt_job_experience' => '2–5 years', '_evt_job_openings' => 2, '_evt_job_skills' => 'PHP, Laravel, React, MySQL, REST APIs, Git' ),
		'excerpt' => 'Build our ERP, POS and CRM products and custom web applications for clients.',
		'content' => '<h2>About the role</h2><p>Work on ERP Super, Bill POS Pro, Custom CRM and custom client applications, from database design to polished React interfaces.</p><h2>What you will do</h2><ul><li>Build features across Laravel APIs and React front-ends</li><li>Design database schemas and reports</li><li>Integrate payment gateways, WhatsApp and third-party APIs</li><li>Write clean, tested and documented code</li></ul><h2>What we are looking for</h2><ul><li>2+ years with PHP/Laravel and React</li><li>Strong SQL and REST API skills</li><li>Good communication with clients and teammates</li></ul>',
	),
	array(
		'slug'  => 'ai-engineer-chatbots-voice-agents',
		'title' => 'AI Engineer (Chatbots & Voice Agents)',
		'dept'  => 'AI & Automation',
		'meta'  => array( '_evt_job_location' => 'Pune / Remote (India)', '_evt_job_type' => 'FULL_TIME', '_evt_job_mode' => 'remote', '_evt_job_experience' => '1–3 years', '_evt_job_openings' => 1, '_evt_job_skills' => 'Python, Node.js, LLM APIs, RAG, Vector databases, WhatsApp Business API, Voice AI' ),
		'excerpt' => 'Build AI chatbots, WhatsApp bots and AI voice calling agents for our clients.',
		'content' => '<h2>About the role</h2><p>Design and ship production AI assistants: website chatbots, WhatsApp automation and voice agents that answer and make calls.</p><h2>What you will do</h2><ul><li>Build retrieval-augmented (RAG) chatbots grounded in client data</li><li>Integrate WhatsApp Business API, telephony and CRMs</li><li>Evaluate, monitor and improve conversation quality</li></ul><h2>What we are looking for</h2><ul><li>Experience with LLM APIs and prompt engineering</li><li>Strong Python or Node.js skills</li><li>Understanding of vector databases and evaluation</li></ul>',
	),
	array(
		'slug'  => 'ui-ux-designer',
		'title' => 'UI/UX Designer (Web & E-commerce)',
		'dept'  => 'Design',
		'meta'  => array( '_evt_job_location' => 'Pune (Kasba Peth)', '_evt_job_type' => 'FULL_TIME', '_evt_job_mode' => 'hybrid', '_evt_job_experience' => '1–3 years', '_evt_job_openings' => 1, '_evt_job_skills' => 'Figma, UX research, Wireframing, Design systems, E-commerce UX' ),
		'excerpt' => 'Design high-converting websites, Shopify stores and product interfaces.',
		'content' => '<h2>About the role</h2><p>Own the design of websites, Shopify stores and product screens from wireframes to developer hand-off.</p><h2>What you will do</h2><ul><li>Create wireframes, prototypes and polished UI in Figma</li><li>Build and maintain design systems</li><li>Run quick usability tests and improve conversion</li></ul><h2>What we are looking for</h2><ul><li>A portfolio of web or e-commerce design work</li><li>Strong Figma skills and an eye for typography</li><li>Understanding of accessibility and responsive design</li></ul>',
	),
	array(
		'slug'  => 'seo-geo-specialist',
		'title' => 'SEO & GEO Specialist',
		'dept'  => 'Marketing',
		'meta'  => array( '_evt_job_location' => 'Pune (Kasba Peth)', '_evt_job_type' => 'FULL_TIME', '_evt_job_mode' => 'hybrid', '_evt_job_experience' => '2–4 years', '_evt_job_openings' => 1, '_evt_job_skills' => 'Technical SEO, Local SEO, Schema, Google Search Console, GA4, Content strategy, GEO' ),
		'excerpt' => 'Grow organic and AI-search visibility for client websites and Shopify stores.',
		'content' => '<h2>About the role</h2><p>Plan and deliver SEO and generative engine optimisation (GEO) for client websites and Shopify stores.</p><h2>What you will do</h2><ul><li>Run technical, local and content SEO audits</li><li>Implement schema and AI-search friendly content</li><li>Report on rankings, traffic and AI referrals</li></ul><h2>What we are looking for</h2><ul><li>2+ years of hands-on SEO results</li><li>Comfort with Search Console, GA4 and SEO tools</li><li>Clear writing and reporting</li></ul>',
	),
	array(
		'slug'  => 'business-development-executive',
		'title' => 'Business Development Executive (IT Services)',
		'dept'  => 'Sales & Business Development',
		'meta'  => array( '_evt_job_location' => 'Pune (Kasba Peth) / Remote (India)', '_evt_job_type' => 'FULL_TIME', '_evt_job_mode' => 'remote', '_evt_job_experience' => '0–2 years', '_evt_job_openings' => 2, '_evt_job_salary' => 'Fixed salary + performance incentives', '_evt_job_skills' => 'Lead generation, Cold calling, LinkedIn prospecting, Email outreach, International sales, CRM, MS Excel, Sales pitching, Negotiation, Client follow-up' ),
		'excerpt' => 'Find and win new clients for our website, Shopify, software and AI services. Remote or Pune, with attractive performance incentives.',
		'content' => '<h2>About the role</h2><p>EvoloTech Software is a Pune-based IT company that builds websites, Shopify stores, custom software (ERP, POS and CRM), AI chatbots and voice agents, and runs SEO and GEO campaigns. We are looking for a confident, target-driven Business Development Executive to find new clients in India and international markets (US, UK, Europe, Middle East and Australia), start conversations with decision-makers and turn them into long-term customers.</p><p>Full-time is preferred. Part-time is open to candidates with a strong sales record. You can work from home anywhere in India or from our Pune office.</p><h2>What you will do</h2><ul><li>Generate qualified leads through LinkedIn, Google Maps, business directories, job portals and online marketplaces</li><li>Research target businesses and identify the decision-makers</li><li>Make outbound calls and send personalised emails and LinkedIn messages</li><li>Pitch our services and schedule discovery calls and demos with our technical team</li><li>Coordinate with our project and technical teams on client requirements, proposals and follow-ups</li><li>Follow up with prospects, share proposals and help close deals</li><li>Build and maintain a clean prospect and client database in our CRM</li><li>Build strong relationships with new and existing clients</li><li>Map markets and competitors to find new business opportunities</li><li>Prepare weekly reports and keep accurate sales records</li></ul><h2>What we are looking for</h2><ul><li>Graduate in any discipline</li><li>Good spoken and written English and Hindi (Marathi is a plus), with good interpersonal skills</li><li>Confidence with cold calling and talking to business owners</li><li>Strong research, convincing and negotiation skills</li><li>Self-motivated, target-oriented and eager to learn, able to work independently in a fast-paced environment</li><li>Working knowledge of MS Excel, MS Word and professional email communication</li><li>Willingness to work some evening hours for international clients when needed</li><li>0–2 years of experience in IT sales, lead generation or business development. Freshers with strong communication skills are welcome</li><li>Bonus: experience selling web development, Shopify, software or digital marketing services to US, UK, European or Middle East clients, or using LinkedIn Sales Navigator and a CRM</li></ul><h2>What we offer</h2><ul><li>Fixed monthly salary plus attractive performance-based incentives</li><li>Work from home, with the option to work from our Pune office</li><li>Training on our services, pricing and sales process</li><li>Clear growth path to Business Development Manager</li><li>Exposure to international clients and markets</li><li>Work with a growing team on web, e-commerce and AI projects</li></ul><h2>How to apply</h2><p>Apply with the form on this page, adding your resume and LinkedIn profile. Tell us briefly about a deal or lead you are proud of. Know someone who would be a great fit? Share this job with them.</p>',
	),
);

$partners = array(
	array( 'Shopify', 'Shopify Partner', 'https://www.shopify.com/partners', 'bag' ),
	array( 'Google', 'Google Partner', 'https://partners.google.com/', 'search' ),
);

return compact( 'pages', 'jobs', 'partners' );
