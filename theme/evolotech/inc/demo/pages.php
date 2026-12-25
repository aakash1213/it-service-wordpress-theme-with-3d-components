<?php
/**
 * Seed content: pages, FAQs, industries, sample testimonials, theme settings.
 * Loaded only by the importer. Page bodies are shortcode blocks, editable in wp-admin.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

/** Wrap a shortcode in a Shortcode block. */
$sc = static function ( $code ) {
	return "<!-- wp:shortcode -->\n" . trim( $code ) . "\n<!-- /wp:shortcode -->\n\n";
};

$why = "users | Experienced team | Skilled developers, designers and consultants who have delivered software, web and mobile projects since 2015.
handshake | Client-focused approach | We work closely with you to understand your needs and shape every solution around your goals.
layers | Proven methodology | Agile delivery, documented processes and constant R&D for quality and on-time releases.
bulb | Innovation & technology | Modern frameworks, cloud and AI, chosen for what works best for your business.
trending | Results-driven | We measure success by outcomes: growth, better customer experiences and revenue.
heart | Long-term partnership | Support, maintenance and advice long after launch, as your trusted technology partner.";

$process = "Discovery & consultation | We understand your business goals, users and needs through detailed discussions.
Planning & design | A clear plan with specifications, architecture, wireframes and timelines.
Development | Agile sprints produce high-quality, scalable, secure software with regular demos.
Testing & QA | Rigorous testing at each stage for flawless performance on every device.
Deployment & integration | Smooth launch and integration with your existing systems.
Maintenance & support | Ongoing support, updates and improvements so your software keeps performing.";

$tech = 'React, Angular, Vue.js, Node.js, PHP, Laravel, Python, Java, .NET, WordPress, Shopify, Adobe Commerce, Flutter, React Native, Kotlin, Swift, AWS, Azure, Google Cloud, Docker, Kubernetes, TensorFlow, MySQL, MongoDB';

$tabs = "Shopify & e-commerce | Shopify, Shopify Plus, Liquid, Hydrogen, Shopify Functions, WooCommerce, Adobe Commerce, OroCommerce, Razorpay, Stripe
AI & automation | OpenAI, Gemini, Claude, LangChain, Vector databases, WhatsApp Business API, Twilio, Exotel, Voice AI, n8n
Web & apps | React, Next.js, Angular, Vue.js, Node.js, PHP, Laravel, WordPress, Flutter, React Native, Kotlin, Swift
Data, cloud & DevOps | Python, Java, .NET, MySQL, PostgreSQL, MongoDB, AWS, Azure, Google Cloud, Docker, Kubernetes, GitHub Actions";

$pages = array(
	'home'         => array(
		'title'   => 'Home',
		'seo_title' => 'EvoloTech | Shopify, AI Agents & Software Development Company in Pune',
		'seo_desc' => 'EvoloTech Software, Pune: Shopify development & Shopify GEO, AI chatbots, AI voice calling agents, WhatsApp bots, custom software and ready-made ERP, POS and CRM since 2015.',
		'content' => $sc( '[evt_hero kicker="Shopify experts · AI agents · Software since 2015" title="Grow faster with Shopify, AI agents and software that works" highlight="AI agents" text="EvoloTech builds high-converting Shopify stores, AI chatbots, voice calling agents and WhatsApp bots, plus custom software and ready-to-use ERP, POS and CRM, for businesses in Pune, across India and worldwide." primary_label="Get a free consultation" primary_url="/contact-us/" secondary_label="Explore Shopify services" secondary_url="/shopify-development-agency/" badges="Pune-based since 2015, Shopify & Shopify Plus, AI chat · voice · WhatsApp" cards="bag|Shopify stores|Built to sell & rank in AI search;bot|AI agents 24/7|Chat, voice & WhatsApp;layers|15+ ready products|ERP Super, Bill POS Pro, CRM"]' )
			. $sc( '[evt_marquee]Shopify Development, Shopify GEO, AI Chatbots, AI Voice Agents, WhatsApp Bots, ERP Super, Bill POS Pro, Custom CRM, Mobile Apps, Custom Software[/evt_marquee]' )
			. $sc( '[evt_bento kicker="What we do" title="Everything you need to sell, serve and scale" highlight="sell, serve and scale" intro="One accountable team for your store, your AI agents and the software that runs your business." align="center"]
bag | Shopify development & Shopify GEO | Custom Shopify and Shopify Plus stores, themes, apps and migrations, optimised for speed, conversions and recommendations in Google and AI assistants like ChatGPT. | big | /shopify-development-agency/
bot | AI chatbots | Website and app chatbots trained on your own content that answer, sell and book 24/7. | normal | /ai-chatbot-development/
mic | Voice & AI calling agents | Human-like AI agents that answer and make calls in English, Hindi and Marathi. | normal | /ai-voice-calling-agents/
whatsapp | WhatsApp chatbots | Catalogues, payments, order updates and AI replies on the official WhatsApp Business API. | wide | /whatsapp-chatbot-development/
code | Custom software & apps | Web apps, mobile apps, ERP and CRM built around your workflows. | wide | /services/custom-software-development/
layers | Ready-made software | ERP Super, Bill POS Pro, Custom CRM and 12 more products you can start using this week. | wide | /products/
[/evt_bento]' )
			. $sc( '[evt_split media="circuit" badge="{years}+|Years of digital delivery" kicker="About EvoloTech" title="Your growth-focused technology partner in Pune" highlight="technology partner" button_label="More about us" button_url="/about-us/"]Since 2015, EvoloTech Software has helped startups, retailers, D2C brands and enterprises turn technology into revenue: online stores that sell, software that removes busywork and AI agents that answer customers instantly.

We combine Shopify expertise, AI engineering and full-stack development under one roof, so your website, store, automations and business software work together instead of in silos.

[evt_button label="Talk to an expert" url="/contact-us/" style="outline"][/evt_split]' )
			. $sc( '[evt_stats bg="alt"]
[evt_company field="founding_year"] | Founded in Pune
[evt_company field="years"]+ | Years of delivery
15+ | Ready-to-use software products
24/7 | AI agents & support for live projects
[/evt_stats]' )
			. $sc( '[evt_products featured="1" count="3" kicker="Ready-made software" title="Launch faster with our software products" highlight="software products" intro="Proven, cloud-based products you can customise to your business, with setup, training and support from our team." align="center" button_label="View all 15 products" button_url="/products/"]' )
			. $sc( '[evt_features kicker="Why choose us" title="Why businesses choose EvoloTech" highlight="EvoloTech" intro="Experience, transparency and a relentless focus on measurable growth." align="center" columns="3" bg="alt"]' . "\n" . $why . "\n[/evt_features]" )
			. $sc( '[evt_process kicker="How we work" title="From idea to launch in six clear steps" highlight="six clear steps" align="center"]' . "\n" . $process . "\n[/evt_process]" )
			. $sc( '[evt_tabs kicker="Technology" title="Modern stack, proven in production" align="center" bg="alt"]' . "\n" . $tabs . "\n[/evt_tabs]" )
			. $sc( '[evt_industries kicker="Industries" title="Industries we serve" intro="Software and stores that understand your sector, its customers and its regulations." align="center"]' )
			. $sc( '[evt_testimonials kicker="Testimonials" title="What our clients say" align="center" bg="alt"]' )
			. $sc( '[evt_globe kicker="From Pune to the world" title="Local team, global delivery" highlight="global delivery"]Our office is in the heart of Pune, Maharashtra, and we work with clients across India and around the world.

Meet us in person or online: you get the responsiveness of a local partner with delivery that works across time zones.

[evt_button label="Visit or contact us" url="/contact-us/" style="outline"][/evt_globe]' )
			. $sc( '[evt_faq group="general" limit="6" kicker="FAQs" title="Questions clients often ask" intro="Can\'t find your answer? Call or WhatsApp us; we reply quickly." bg="alt"]' )
			. $sc( '[evt_posts count="3" kicker="Insights" title="Latest from our blog" align="center" button_label="Read all articles"]' )
			. $sc( '[evt_cta title="Ready to grow with Shopify, AI and smarter software?" highlight="Shopify, AI" text="Book a free 30-minute consultation. We will review your goals and suggest the fastest path to results."]' ),
	),
	'shopify-development-agency' => array(
		'title'    => 'Shopify Development Agency',
		'template' => 'page-templates/landing.php',
		'seo_title' => 'Shopify Development Agency in Pune | Shopify Experts & Shopify GEO',
		'seo_desc' => 'Shopify experts in Pune: Shopify & Shopify Plus store development, custom themes and apps, migrations, speed optimisation, Shopify SEO and GEO for AI search.',
		'faqs'     => array(
			array( 'q' => 'How long does it take to build a Shopify store?', 'a' => 'A store on a customised premium theme typically takes 3 to 6 weeks; a fully custom theme with integrations usually takes 6 to 12 weeks, depending on the catalogue and features.' ),
			array( 'q' => 'Can you migrate my store from WooCommerce, Magento or another platform?', 'a' => 'Yes. We migrate products, customers, orders, content and URLs, with 301 redirects to protect your search rankings.' ),
			array( 'q' => 'What is Shopify GEO and why does it matter?', 'a' => 'Shopify GEO (generative engine optimisation) structures your product data, schema and content so AI assistants like ChatGPT, Gemini and Perplexity can understand and recommend your products. It is becoming a new source of high-intent traffic.' ),
			array( 'q' => 'Do you build custom Shopify apps?', 'a' => 'Yes. We build private and public Shopify apps, checkout extensions and Shopify Functions for custom discounts, shipping and payment logic.' ),
			array( 'q' => 'Do you work with Shopify Plus brands?', 'a' => 'Yes. We work with Shopify Plus features such as checkout extensibility, B2B, multiple expansion stores and automation with Shopify Flow.' ),
			array( 'q' => 'Do you provide support after launch?', 'a' => 'Yes. Monthly plans cover updates, speed and SEO monitoring, new features, CRO experiments and urgent fixes.' ),
		),
		'content'  => $sc( '[evt_hero kicker="Shopify development · Shopify Plus · Shopify GEO" title="Shopify stores that sell more and get recommended by AI" highlight="get recommended by AI" text="We design, build and grow Shopify and Shopify Plus stores that load fast, convert visitors and rank in Google and AI assistants like ChatGPT, Gemini and Perplexity." primary_label="Get a Shopify quote" primary_url="/contact-us/#service=Shopify%20Development" secondary_label="Free store audit" secondary_url="/contact-us/#service=Shopify%20Speed%20%26%20Conversion%20Optimisation" badges="Custom themes & apps, Migrations without SEO loss, Speed & CRO, Shopify GEO" scene="bag" cards="gauge|Fast by design|Core Web Vitals ready;sparkles|Shopify GEO|AI-search ready products;bag|Shopify Plus|B2B, checkout & Flow"]' )
			. $sc( '[evt_marquee]Store Setup, Custom Themes, Shopify Apps, Shopify Plus, Migrations, Speed Optimisation, CRO, Shopify SEO, Shopify GEO, Headless Hydrogen[/evt_marquee]' )
			. $sc( '[evt_bento kicker="Shopify services" title="End-to-end Shopify expertise" highlight="Shopify expertise" intro="Everything your store needs, from first launch to Shopify Plus scale." align="center"]
bag | Shopify store development | New stores on premium or fully custom Online Store 2.0 themes, designed around your brand and products, with payments, shipping, taxes and apps configured correctly. | big |
pen | Custom theme development | Pixel-perfect custom sections, product templates and landing pages your team can edit. | normal |
plug | Custom apps & integrations | Shopify apps, Functions, checkout extensions and ERP, CRM or WhatsApp integrations. | normal |
refresh | Migration to Shopify | Move from WooCommerce, Magento, Wix or custom sites without losing data or rankings. | wide |
gauge | Speed & CRO | Faster pages and smarter product pages that convert more of your traffic. | wide | /services/shopify-store-optimization/
sparkles | Shopify SEO & GEO | Schema, content and feeds that win Google and AI assistant recommendations. | wide | /services/shopify-seo-geo/
[/evt_bento]' )
			. $sc( '[evt_split media="globe" kicker="Shopify GEO" title="Be the store AI assistants recommend" highlight="AI assistants recommend"]More shoppers now ask ChatGPT, Gemini and Perplexity what to buy. Those assistants recommend stores with clear, structured and trustworthy product information.

<ul class="check-list"><li>[evt_company field="company_name" link="0"] adds complete Product, Offer, Review and FAQ schema</li><li>Product pages rewritten around real buyer questions</li><li>Clean Google Merchant Center feeds and AI-ready attributes</li><li>llms.txt, AI-crawler access and brand-entity consistency</li><li>Monthly tracking of AI referrals and mentions</li></ul>

[evt_button label="Get a Shopify GEO audit" url="/contact-us/#service=Shopify%20SEO%20%26%20GEO%20(AI%20Search)" style="primary"][/evt_split]' )
			. $sc( '[evt_compare kicker="The difference" title="A typical store vs an EvoloTech-built store" cols="Capability, EvoloTech Shopify build, Typical template store" align="center" bg="alt"]
Mobile Core Web Vitals passed | yes | no
Complete product & FAQ schema | yes | no
AI-search (GEO) ready product data | yes | no
Lean theme with minimal apps | yes | no
Conversion-focused product pages | yes | Partial
Analytics & GA4 e-commerce events | yes | Partial
Ongoing CRO & SEO support | yes | no
[/evt_compare]' )
			. $sc( '[evt_process kicker="Our process" title="How we build your Shopify store" align="center"]
Discovery | Goals, catalogue, customers, competitors and integrations.
UX & design | Wireframes and conversion-focused designs for key templates.
Development | Theme, apps, payments, shipping and integrations.
Content & SEO | Product data, schema, redirects and GEO foundations.
Testing & launch | Device, speed and checkout testing, then go-live.
Grow | Monthly CRO, SEO, GEO and new features.
[/evt_process]' )
			. $sc( '[evt_pricing kicker="Packages" title="Shopify packages for every stage" align="center" bg="alt"]
Launch | Custom quote | For new brands going online | Premium theme customised to your brand; Up to 100 products imported; Payments, shipping & GST setup; Essential apps & GA4; Basic SEO & schema; 30 days of support | | Get a quote | /contact-us/#service=Shopify%20Development
Growth | Custom quote | For growing D2C brands | Custom Online Store 2.0 theme; Speed & Core Web Vitals optimisation; Shopify SEO & GEO setup; WhatsApp & CRM integration; Conversion-focused product pages; 90 days of support | 1 | Get a quote | /contact-us/#service=Shopify%20Development
Plus & custom | Custom quote | For Shopify Plus & complex stores | Shopify Plus & B2B features; Custom apps & Shopify Functions; ERP / inventory integrations; Headless (Hydrogen) options; Dedicated team; Ongoing SLA support | | Talk to us | /contact-us/#service=Shopify%20Development
[/evt_pricing]' )
			. $sc( '[evt_tabs kicker="Integrations" title="Apps and integrations we work with" align="center"]
Payments & shipping | Razorpay, PayU, Cashfree, Stripe, PayPal, Shiprocket, Delhivery, Blue Dart
Marketing | Klaviyo, Meta & Google channels, WhatsApp Business API, Judge.me, Yotpo, Mailchimp
Operations | ERP Super, Custom CRM, Tally, Zoho, Unicommerce, Google Sheets
AI & automation | AI chatbots, AI calling agents, Shopify Flow, Shopify Functions, n8n
[/evt_tabs]' )
			. $sc( '[evt_faq source="page" kicker="FAQs" title="Shopify development questions"]' )
			. $sc( '[evt_cta title="Let\'s build a Shopify store that sells" highlight="sells" text="Get a free store audit or project estimate within one working day." button_label="Get a free audit" button_url="/contact-us/#service=Shopify%20Development"]' ),
	),
	'ai-chatbot-development' => array(
		'title'    => 'AI Chatbot Development',
		'template' => 'page-templates/landing.php',
		'seo_title' => 'AI Chatbot Development Company in Pune | Chatbot as a Service',
		'seo_desc' => 'AI chatbot as a service: custom chatbots trained on your business data for your website, app, Shopify store and WhatsApp. Capture leads and support customers 24/7.',
		'faqs'     => array(
			array( 'q' => 'What is an AI chatbot as a service?', 'a' => 'We design, build, host and continuously improve an AI chatbot for you on a monthly plan, so you get a production-ready assistant without hiring an AI team.' ),
			array( 'q' => 'What data is the chatbot trained on?', 'a' => 'Your own content: website pages, product catalogues, FAQs, policies, documents and, if you wish, CRM or order data through secure integrations.' ),
			array( 'q' => 'Will the chatbot give wrong answers?', 'a' => 'We ground answers in your approved content, set clear boundaries, and route anything uncertain to a human. Conversations are reviewed and the bot is improved regularly.' ),
			array( 'q' => 'Which languages does it support?', 'a' => 'English, Hindi, Marathi and many other languages, with automatic language detection.' ),
			array( 'q' => 'Can it connect to WhatsApp and my CRM?', 'a' => 'Yes. The same AI can run on your website, inside your app and on WhatsApp, and log leads and conversations in your CRM.' ),
			array( 'q' => 'How long does it take to launch?', 'a' => 'A focused support or lead-generation chatbot can go live in about 2 to 4 weeks; complex integrations take longer.' ),
		),
		'content'  => $sc( '[evt_hero variant="chat" kicker="AI chatbot as a service" title="AI chatbots that answer, sell and book, 24/7" highlight="24/7" text="Custom AI chatbots trained on your products, services and policies for your website, app, Shopify store and WhatsApp. Resolve questions instantly, capture qualified leads and free your team for high-value work." primary_label="Book a chatbot demo" primary_url="/contact-us/#service=AI%20Chatbot%20Development" secondary_label="See use cases" secondary_url="#use-cases" badges="Trained on your data, English · Hindi · Marathi, Human handover" scene="bubbles"][evt_chat_demo style="web" name="EvoloTech Assistant"]
user: Hi! Do you build Shopify stores?
bot: Yes! We build custom Shopify and Shopify Plus stores, and optimise them for speed and AI search. What do you sell?
user: Handmade jewellery. About 200 products.
bot: Great fit for our Growth package. Shall I book a free 30-minute call with our Shopify team?
user: Yes, tomorrow afternoon.
bot: Booked for 3:00 PM tomorrow. A confirmation is on its way to your email and WhatsApp.
[/evt_chat_demo][/evt_hero]' )
			. $sc( '[evt_bento id="use-cases" kicker="Use cases" title="What your AI chatbot can do" highlight="AI chatbot" align="center"]
message | 24/7 customer support | Instant, accurate answers about products, orders, services and policies, grounded in your own content. | big |
target | Lead capture & qualification | Ask the right questions and push hot leads to your CRM and sales team. | normal |
calendar | Appointment booking | Book, reschedule and remind, synced with your calendar. | normal |
cart | E-commerce assistant | Product recommendations, order tracking and abandoned-cart recovery for Shopify. | wide |
users | Internal knowledge bot | Help staff find SOPs, HR policies and product information in seconds. | wide |
graduation | Admissions & enquiries | Guide students and parents through courses, fees and applications. | wide |
[/evt_bento]' )
			. $sc( '[evt_features kicker="Features" title="Enterprise-grade, business-friendly" align="center" columns="3" bg="alt"]
brain | Trained on your knowledge | Website, documents, catalogues and FAQs, with answers grounded in your approved content.
chat | Natural conversations | Understands intent, follows context and replies in the customer’s language.
plug | Deep integrations | CRM, Shopify, WhatsApp, calendars, ticketing and payment links.
users | Human handover | Seamless transfer to your team with full conversation context.
lock | Secure & compliant | Role-based access, data protection and no training on your data without consent.
chart | Analytics dashboard | Conversations, resolution rate, leads and top questions in one place.
[/evt_features]' )
			. $sc( '[evt_compare kicker="Why AI" title="AI chatbot vs traditional options" cols="Capability, EvoloTech AI chatbot, Rule-based bot, Human-only support" align="center"]
Available 24/7 | yes | yes | no
Understands free-text questions | yes | no | yes
Answers from your documents | yes | no | yes
Handles hundreds of chats at once | yes | yes | no
Multilingual | yes | Partial | Partial
Hands over complex cases | yes | Partial | yes
Cost per conversation | Low | Low | High
[/evt_compare]' )
			. $sc( '[evt_process kicker="How it works" title="Live in weeks, not months" align="center" bg="alt"]
Discover | Choose use cases, channels and success metrics.
Train | Connect your content and define tone, rules and boundaries.
Integrate | Connect CRM, Shopify, WhatsApp, calendar or helpdesk.
Test | Test with real questions and refine answers.
Launch | Go live on your website, app and WhatsApp.
Improve | Monthly reviews of conversations and new training.
[/evt_process]' )
			. $sc( '[evt_pricing kicker="Plans" title="Chatbot-as-a-service plans" intro="Monthly plans include hosting, maintenance and continuous improvement. Pricing depends on channels, integrations and conversation volume." align="center"]
Starter | Custom quote | For small businesses | Website chatbot; Trained on website & FAQs; Lead capture to email; Monthly improvement; Standard support | | Get a quote | /contact-us/#service=AI%20Chatbot%20Development
Business | Custom quote | For growing teams | Website + WhatsApp; Documents & catalogue training; CRM & calendar integration; Human handover; Analytics dashboard; Priority support | 1 | Get a quote | /contact-us/#service=AI%20Chatbot%20Development
Enterprise | Custom quote | For complex operations | Multiple bots & languages; Custom integrations & APIs; Order & account lookups; Security reviews; Dedicated success manager | | Talk to us | /contact-us/#service=AI%20Chatbot%20Development
[/evt_pricing]' )
			. $sc( '[evt_faq source="page" kicker="FAQs" title="AI chatbot questions" bg="alt"]' )
			. $sc( '[evt_cta title="See an AI chatbot trained on your business" highlight="your business" text="Book a free demo and we will show you a prototype built on your own website content." button_label="Book a free demo" button_url="/contact-us/#service=AI%20Chatbot%20Development"]' ),
	),
	'ai-voice-calling-agents' => array(
		'title'    => 'Voice & AI Calling Agents',
		'template' => 'page-templates/landing.php',
		'seo_title' => 'AI Voice Agents & AI Calling Agents | Inbound & Outbound | EvoloTech',
		'seo_desc' => 'Human-like AI voice agents for inbound and outbound calls in English, Hindi and Marathi: appointment booking, lead qualification, reminders and COD confirmation 24/7.',
		'faqs'     => array(
			array( 'q' => 'What is an AI calling agent?', 'a' => 'An AI calling agent is a voice assistant that holds natural phone conversations: it understands what callers say, answers from your business information and takes actions such as booking appointments or updating your CRM.' ),
			array( 'q' => 'Can it work with my existing phone number?', 'a' => 'Yes. We connect the agent to your existing number or a new virtual number through providers such as Twilio, Exotel or your telephony system.' ),
			array( 'q' => 'Which languages are supported?', 'a' => 'English, Hindi and Marathi out of the box, with more Indian and international languages available.' ),
			array( 'q' => 'Is outbound AI calling legal?', 'a' => 'Outbound calls must follow telecom regulations, consent and Do-Not-Disturb rules. We design campaigns for compliance and recommend clear AI disclosure at the start of every call.' ),
			array( 'q' => 'What happens if the AI cannot handle a call?', 'a' => 'It transfers the caller to a person with a summary of the conversation, or schedules a callback.' ),
		),
		'content'  => $sc( '[evt_hero variant="chat" kicker="Voice AI · AI calling agents" title="AI voice agents that answer and make calls like your best rep" highlight="answer and make calls" text="Human-like AI voice agents that pick up every call on the first ring, speak English, Hindi and Marathi, book appointments, qualify leads and follow up, 24/7, and log everything in your CRM." primary_label="Hear a demo call" primary_url="/contact-us/#service=Voice%20%26%20AI%20Calling%20Agents" secondary_label="Explore use cases" secondary_url="#voice-use-cases" badges="Inbound & outbound, Natural multilingual voice, CRM & calendar sync" scene="wave"][evt_chat_demo style="voice" name="AI Receptionist"]
bot: Good afternoon, thank you for calling Sunrise Clinic. I’m the AI assistant. How can I help?
user: I want to book an appointment with the dentist this week.
bot: Sure. Dr. Mehta is available Thursday at 11:30 AM or Friday at 5 PM. Which works better?
user: Friday evening.
bot: Done: Friday at 5 PM with Dr. Mehta. I have sent the confirmation by SMS and WhatsApp.
[/evt_chat_demo][/evt_hero]' )
			. $sc( '[evt_bento id="voice-use-cases" kicker="Use cases" title="Calls your AI agent can handle" highlight="AI agent" align="center"]
phone-call | Inbound reception | Answer every call, handle FAQs and route complex calls with a summary. | big |
calendar | Appointment booking | Book, reschedule and remind for clinics, salons, service centres and consultants. | normal |
target | Lead qualification | Call new leads within minutes and pass hot prospects to sales. | normal |
cart | COD & order confirmation | Confirm cash-on-delivery orders and reduce RTO for e-commerce. | wide |
wallet | Payment reminders | Polite, consistent reminders for dues, EMIs and renewals. | wide |
star | Feedback & surveys | Collect ratings and feedback after service or delivery. | wide |
[/evt_bento]' )
			. $sc( '[evt_split media="wave" kicker="Why voice AI" title="Never miss a call, never miss a lead" highlight="never miss a lead" reverse="1" bg="alt"]Missed calls are missed revenue. AI voice agents answer instantly, scale to hundreds of simultaneous calls during peaks and follow the same script quality every time.

<ul class="check-list"><li>Natural voices with interruptions handled gracefully</li><li>Real-time lookups in your CRM, calendar or order system</li><li>Call recordings, transcripts and AI summaries</li><li>Smart transfer to humans for complex or sensitive calls</li><li>Dashboards for call outcomes, conversions and costs</li></ul>[/evt_split]' )
			. $sc( '[evt_compare kicker="Compare" title="AI voice agent vs IVR vs call centre" cols="Capability, AI voice agent, IVR menu, Call centre" align="center"]
Answers 24/7 instantly | yes | yes | Partial
Natural conversation | yes | no | yes
Takes actions (book, update CRM) | yes | Partial | yes
Handles call peaks | yes | yes | no
Multilingual | yes | Partial | Partial
Consistent quality | yes | yes | Partial
Cost per call | Low | Low | High
[/evt_compare]' )
			. $sc( '[evt_process kicker="How it works" title="From script to live calls" align="center" bg="alt"]
Map calls | Identify call types, scripts and outcomes.
Design voice | Choose voice, languages, tone and guardrails.
Connect | Phone number, CRM, calendar and order systems.
Test | Hundreds of simulated and real test calls.
Go live | Launch with monitoring and human fallback.
Optimise | Weekly review of transcripts and outcomes.
[/evt_process]' )
			. $sc( '[evt_pricing kicker="Plans" title="Voice AI plans" intro="Usage-based pricing depends on call minutes, languages and integrations." align="center"]
Inbound | Custom quote | AI receptionist | Answers every inbound call; FAQs & call routing; Appointment booking; Call summaries by email; Monthly tuning | | Get a quote | /contact-us/#service=Voice%20%26%20AI%20Calling%20Agents
Inbound + Outbound | Custom quote | Sales & operations | Everything in Inbound; Outbound lead calls; Reminders & COD confirmation; CRM integration; Analytics dashboard | 1 | Get a quote | /contact-us/#service=Voice%20%26%20AI%20Calling%20Agents
Enterprise | Custom quote | High volume & custom | Multiple agents & languages; Custom integrations; Compliance workflows; Dedicated support & SLA | | Talk to us | /contact-us/#service=Voice%20%26%20AI%20Calling%20Agents
[/evt_pricing]' )
			. $sc( '[evt_faq source="page" kicker="FAQs" title="Voice AI questions" bg="alt"]' )
			. $sc( '[evt_cta title="Hear your own AI voice agent" highlight="AI voice agent" text="We will set up a demo agent with your business details so you can call it yourself." button_label="Request a demo call" button_url="/contact-us/#service=Voice%20%26%20AI%20Calling%20Agents"]' ),
	),
	'whatsapp-chatbot-development' => array(
		'title'    => 'WhatsApp Chatbot Development',
		'template' => 'page-templates/landing.php',
		'seo_title' => 'WhatsApp Chatbot Development & WhatsApp Business API | EvoloTech',
		'seo_desc' => 'AI-powered WhatsApp chatbots on the official WhatsApp Business API: catalogues, payments, order updates, abandoned-cart recovery and broadcasts, integrated with Shopify and CRM.',
		'faqs'     => array(
			array( 'q' => 'Do I need the WhatsApp Business API for a chatbot?', 'a' => 'Yes. Automated chatbots, multiple agents and integrations require the official WhatsApp Business API (WhatsApp Business Platform). We handle setup and verification with you.' ),
			array( 'q' => 'How is WhatsApp messaging charged?', 'a' => 'Meta charges per message or conversation depending on its category (marketing, utility, authentication or service). Our plans cover the chatbot platform and development; Meta charges are billed at actual usage.' ),
			array( 'q' => 'Can customers pay inside WhatsApp?', 'a' => 'Yes. We can send payment links or use supported in-chat payment options with Razorpay, PayU and other gateways.' ),
			array( 'q' => 'Can it integrate with my Shopify store?', 'a' => 'Yes. Order confirmations, shipping updates, COD verification and abandoned-cart recovery can be triggered automatically from Shopify.' ),
			array( 'q' => 'Can I get the green tick?', 'a' => 'Official Business Account (blue/green tick) approval is decided by Meta. We help you prepare a strong application, but approval is not guaranteed.' ),
		),
		'content'  => $sc( '[evt_hero variant="chat" kicker="WhatsApp Business API · AI chatbot" title="Sell, support and notify customers on WhatsApp" highlight="on WhatsApp" text="AI-powered WhatsApp chatbots on the official WhatsApp Business API: answer questions, share catalogues, take payments, send order updates and recover abandoned carts, integrated with your Shopify store and CRM." primary_label="Get a WhatsApp bot" primary_url="/contact-us/#service=WhatsApp%20Chatbot%20%26%20Automation" secondary_label="See what it can do" secondary_url="#wa-use-cases" badges="Official WhatsApp Business API, AI replies + human agents, Shopify & CRM integration" scene="whatsapp"][evt_chat_demo style="whatsapp" name="Your Brand" status="Business account · typically replies instantly"]
user: Hi, is the blue cotton kurta available in M?
bot: Yes! Blue Cotton Kurta (M) is in stock at ₹1,499. Would you like to order it?
user: Yes please
bot: Here is your secure payment link. Pay by UPI or card and we will ship today.
user: Paid ✅
bot: Thank you! Order #2048 is confirmed. We will share tracking details on WhatsApp.
[/evt_chat_demo][/evt_hero]' )
			. $sc( '[evt_bento id="wa-use-cases" kicker="Use cases" title="One chat, every customer journey" highlight="every customer journey" align="center"]
cart | WhatsApp commerce | Catalogue browsing, cart, payment links and order confirmation, all inside WhatsApp. | big |
message | AI customer support | Instant answers to FAQs, order status and returns, 24/7. | normal |
refresh | Abandoned cart recovery | Automatic reminders with the cart link for Shopify stores. | normal |
truck | Order & delivery updates | Confirmations, shipping, COD verification and delivery alerts. | wide |
megaphone | Broadcast campaigns | Offers and launches to opted-in customers with approved templates. | wide |
target | Lead generation | Click-to-WhatsApp ads, qualification and CRM sync. | wide |
[/evt_bento]' )
			. $sc( '[evt_features kicker="Features" title="Everything included" align="center" columns="3" bg="alt"]
shield | Official API setup | Number registration, Meta Business verification and template approvals.
bot | AI + rule-based flows | Smart AI answers combined with guided menus and buttons.
users | Shared team inbox | Multiple agents, assignments and seamless human handover.
cart | Catalogue & payments | Product catalogues, payment links and order capture.
plug | Integrations | Shopify, WooCommerce, Custom CRM, Razorpay, Google Sheets and APIs.
chart | Analytics | Delivery, read rates, conversions and campaign performance.
[/evt_features]' )
			. $sc( '[evt_compare kicker="Compare" title="WhatsApp Business app vs EvoloTech WhatsApp chatbot" cols="Capability, EvoloTech WhatsApp chatbot, WhatsApp Business app" align="center"]
Automated AI replies | yes | no
Multiple agents on one number | yes | no
Shopify & CRM integration | yes | no
Order & payment notifications | yes | no
Approved broadcast campaigns | yes | Partial
Analytics & reports | yes | Partial
[/evt_compare]' )
			. $sc( '[evt_process kicker="How it works" title="Launch your WhatsApp bot in 4 steps" align="center" bg="alt"]
Set up API | Number, Meta Business verification and display name.
Design flows | Conversations, templates, catalogues and AI knowledge.
Integrate | Shopify, CRM, payment gateway and notifications.
Launch & grow | Go live, run campaigns and improve monthly.
[/evt_process]' )
			. $sc( '[evt_pricing kicker="Plans" title="WhatsApp chatbot plans" intro="Meta conversation charges are billed separately at actual usage." align="center"]
Starter | Custom quote | Support & enquiries | API setup & verification; FAQ & AI replies; Lead capture; Shared inbox; Monthly report | | Get a quote | /contact-us/#service=WhatsApp%20Chatbot%20%26%20Automation
Commerce | Custom quote | For Shopify & online stores | Everything in Starter; Catalogue & payment links; Order, shipping & COD flows; Abandoned-cart recovery; Broadcast campaigns | 1 | Get a quote | /contact-us/#service=WhatsApp%20Chatbot%20%26%20Automation
Enterprise | Custom quote | Custom workflows | Custom CRM / ERP integrations; Multiple numbers & teams; Advanced AI agents; Dedicated support | | Talk to us | /contact-us/#service=WhatsApp%20Chatbot%20%26%20Automation
[/evt_pricing]' )
			. $sc( '[evt_faq source="page" kicker="FAQs" title="WhatsApp chatbot questions" bg="alt"]' )
			. $sc( '[evt_cta title="Turn WhatsApp into your best sales channel" highlight="best sales channel" text="Get a free WhatsApp automation plan for your business." button_label="Get my free plan" button_url="/contact-us/#service=WhatsApp%20Chatbot%20%26%20Automation"]' ),
	),
	'products'     => array(
		'title'    => 'Products',
		'kicker'   => 'Ready-to-use software',
		'subtitle' => 'Cloud-based ERP, POS, CRM and industry software you can start using this week, customised to your business by the team that built it.',
		'seo_title' => 'Business Software Products: ERP Super, Bill POS Pro, Custom CRM | EvoloTech',
		'seo_desc' => 'Ready-to-use cloud software from EvoloTech, Pune: ERP Super, Bill POS Pro, Custom CRM, HRM, Supermart, Resto POS, hospital, hotel, transport and NGO software.',
		'schema'   => 'CollectionPage',
		'faqs'     => array(
			array( 'q' => 'Can I try the software before buying?', 'a' => 'Yes. We offer a free live demo and, for most products, a trial on a demo account.' ),
			array( 'q' => 'Do you offer one-time licence or subscription pricing?', 'a' => 'Both options are available for most products, depending on hosting and support requirements. Contact us for a quote.' ),
			array( 'q' => 'Can you migrate data from my current software?', 'a' => 'Yes. We help import products, customers, opening balances and stock from spreadsheets or your existing software.' ),
			array( 'q' => 'Does the software work on mobile?', 'a' => 'Yes. All products are responsive web applications that work on desktops, tablets and phones.' ),
		),
		'content'  => $sc( '[evt_products filter="1" kicker="Our products" title="Software for every type of business" highlight="every type of business" align="center"]' )
			. $sc( '[evt_features kicker="Why our products" title="Built by developers who support you" align="center" columns="3" bg="alt"]
cloud | Cloud-based, any device | Secure web apps that work on desktop, tablet and mobile.
pen | Customisable | Add fields, workflows, reports and your branding.
receipt | GST-ready | Invoices and reports designed for Indian compliance.
plug | Integrations | Connect with Shopify, WhatsApp, Tally, payment gateways and AI agents.
users | Training & onboarding | Data import, setup and team training included.
shield | Secure & backed up | Role-based access, encryption and automatic backups.
[/evt_features]' )
			. $sc( '[evt_process kicker="Getting started" title="Go live in days" align="center"]
Free demo | See the product with your own scenarios.
Configure | Set up masters, users, taxes and branding.
Import data | Bring in products, customers and balances.
Train & launch | Team training and go-live support.
[/evt_process]' )
			. $sc( '[evt_faq source="page" kicker="FAQs" title="Product questions" bg="alt"]' )
			. $sc( '[evt_cta title="Need software tailored to your business?" text="Book a free demo of any product, or ask us to build something custom."]' ),
	),
	'about-us'     => array(
		'title'    => 'About Us',
		'kicker'   => 'About EvoloTech',
		'subtitle' => 'A Pune-based software development company helping businesses grow with technology since 2015.',
		'seo_title' => 'About EvoloTech Software | Software Company in Pune Since 2015',
		'seo_desc' => 'Founded in Pune in 2015, EvoloTech Software (Evolotech Softwares LLP) builds custom software, websites, mobile apps and digital marketing for startups and enterprises.',
		'schema'   => 'AboutPage',
		'content'  => $sc( '[evt_split media="circuit" badge="{years}+|Years of digital delivery" kicker="Our story" title="Building digital solutions since 2015" highlight="since 2015"]EvoloTech Software was founded in Pune in 2015 with a simple vision: to give businesses of every size access to top-tier software development services.

From our beginnings we have been committed to delivering high-quality, innovative and cost-effective technology solutions. Over the years we have grown into a full-service software company serving clients across many industries, with custom software, websites, e-commerce, mobile apps, cloud and digital marketing under one roof.

We believe in a collaborative approach: we listen, we understand your goals and we work hard to exceed your expectations.[/evt_split]' )
			. $sc( '[evt_stats bg="gradient"]
[evt_company field="founding_year"] | Founded in Pune
[evt_company field="years"]+ | Years of experience
15+ | Ready software products
12+ | Industries served
[/evt_stats]' )
			. $sc( '[evt_features kicker="Purpose" title="Our mission and vision" align="center" columns="2"]
target | Our mission | To empower businesses by delivering transformative software development services that drive growth and innovation, and through technology to improve the lives of the people who use it.
rocket | Our vision | To be the technology partner businesses trust most: known for value-driven design and development, delivered with care for time, cost and quality.
[/evt_features]' )
			. $sc( '[evt_features kicker="Our values" title="What we stand for" highlight="stand for" align="center" columns="3" bg="light"]
star | Excellence | We are dedicated to the highest standards of quality in everything we deliver.
bulb | Innovation | We embrace new technologies and fresh approaches to create cutting-edge solutions.
handshake | Collaboration | We work closely with clients, building partnerships on trust and mutual respect.
shield | Integrity | We operate with honesty and transparency in every interaction.
trending | Results-driven | We focus on measurable outcomes that drive growth and better customer experiences.
heart | Client satisfaction | Your success is our priority, and we commit to exceeding expectations.
[/evt_features]' )
			. $sc( '[evt_section kicker="Our team" title="Experienced people who love technology" width="narrow"]Our team brings together software developers, designers, project managers and technology consultants. We share a passion for technology and a relentless pursuit of excellence.

Our diverse skill set lets us tackle complex challenges and deliver solutions that move your business forward. We keep learning, experimenting and improving so that you benefit from what works best today.[/evt_section]' )
			. $sc( '[evt_team align="center"]' )
			. $sc( '[evt_process kicker="Our approach" title="A structured, collaborative process" align="center"]' . "\n" . $process . "\n[/evt_process]" )
			. $sc( '[evt_section kicker="Company information" title="EvoloTech at a glance" width="narrow" bg="light"]<table class="facts-table"><tbody>
<tr><th scope="row">Brand name</th><td>[evt_company field="company_name"]</td></tr>
<tr><th scope="row">Registered entity</th><td>[evt_company field="legal_name"]</td></tr>
<tr><th scope="row">LLPIN</th><td>[evt_company field="registration_id"]</td></tr>
<tr><th scope="row">Founded</th><td>[evt_company field="founding_date"]</td></tr>
<tr><th scope="row">Headquarters</th><td>[evt_company field="address"]</td></tr>
<tr><th scope="row">Phone</th><td>[evt_company field="phone"]</td></tr>
<tr><th scope="row">Email</th><td>[evt_company field="email"]</td></tr>
<tr><th scope="row">Services</th><td>Custom software, websites, e-commerce, mobile apps, UI/UX, cloud, DevOps, data and AI, SEO and digital marketing, branding, hosting, consulting</td></tr>
</tbody></table>[/evt_section]' )
			. $sc( '[evt_cta title="Let\'s build something great together" text="Tell us about your project. We will get back to you within one working day."]' ),
	),
	'services'     => array(
		'title'    => 'Services',
		'kicker'   => 'What we do',
		'subtitle' => 'A full range of software development, web, mobile, cloud and digital marketing services, from custom solutions to complete digital transformation.',
		'seo_title' => 'IT Services in Pune: Shopify, AI Agents, Software & Apps | EvoloTech',
		'seo_desc' => 'EvoloTech services: Shopify development & Shopify GEO, AI chatbots, voice & WhatsApp agents, custom software, web and mobile apps, cloud, SEO and branding.',
		'schema'   => 'CollectionPage',
		'content'  => $sc( '[evt_services category="shopify-e-commerce" id="shopify-e-commerce" kicker="Shopify & e-commerce" title="Sell more online" highlight="Sell more" intro="Shopify stores, speed, conversion and AI-search visibility." align="center" columns="3"]' )
			. $sc( '[evt_services category="ai-automation" id="ai-automation" kicker="AI & automation" title="AI agents that work around the clock" highlight="AI agents" align="center" columns="3" bg="alt"]' )
			. $sc( '[evt_services category="software-apps" id="software-apps" kicker="Software & apps" title="Custom software, web and mobile apps" highlight="Custom software" align="center" columns="3"]' )
			. $sc( '[evt_services category="cloud-growth-support" id="cloud-growth-support" kicker="Cloud, growth & support" title="Scale, market and run with confidence" highlight="Scale" align="center" columns="3" bg="alt"]' )
			. $sc( '[evt_process kicker="How we deliver" title="One proven process for every project" align="center" bg="light"]' . "\n" . $process . "\n[/evt_process]" )
			. $sc( '[evt_tabs kicker="Technology" title="Technologies we work with" align="center"]' . "\n" . $tabs . "\n[/evt_tabs]" )
			. $sc( '[evt_faq group="services" kicker="FAQs" title="Questions about our services"]' )
			. $sc( '[evt_cta title="Not sure which service you need?" text="Book a free consultation and we will recommend the right approach for your goals and budget."]' ),
	),
	'clients'      => array(
		'title'    => 'Clients & Case Studies',
		'kicker'   => 'Our clients',
		'subtitle' => 'We deliver successful projects for clients across a diverse range of industries, from startups to established enterprises.',
		'seo_title' => 'Clients, Case Studies & Industries Served | EvoloTech Software',
		'seo_desc' => 'See the industries EvoloTech serves, from fintech, healthcare and retail to logistics, manufacturing and education, plus client case studies and testimonials.',
		'content'  => $sc( '[evt_industries kicker="Industries" title="Industries we serve" intro="Our team has built solutions for organisations across these sectors." align="center"]' )
			. $sc( '[evt_clients kicker="Trusted by" title="Businesses we have worked with" align="center"]' )
			. $sc( '[evt_case_studies kicker="Case studies" title="Success stories" align="center"]' )
			. $sc( '[evt_testimonials kicker="Testimonials" title="What our clients say" align="center" bg="light"]' )
			. $sc( '[evt_features kicker="Working with us" title="What every client can expect" align="center" columns="3"]
message | Clear communication | A dedicated point of contact, regular updates and demos you can see.
calendar | Predictable delivery | Agreed milestones and transparent progress tracking.
shield | Quality & security | Code reviews, testing and secure practices on every project.
[/evt_features]' )
			. $sc( '[evt_cta title="Your success story could be next" text="Let\'s talk about what you want to achieve."]' ),
	),
	'blog'         => array(
		'title'    => 'Blog',
		'kicker'   => 'Insights',
		'subtitle' => 'Practical insights on software development, web, mobile apps, cloud, AI, SEO and digital transformation from the EvoloTech team.',
		'seo_title' => 'Blog: Software, Web, App Development & SEO Insights | EvoloTech',
		'seo_desc' => 'Guides and insights on custom software, web and mobile app development, e-commerce, cloud, AI and SEO from EvoloTech Software, Pune.',
		'content'  => '',
	),
	'faqs'         => array(
		'title'    => 'FAQs',
		'kicker'   => 'Help centre',
		'subtitle' => 'Answers to the questions we hear most about working with EvoloTech: services, pricing, process and support.',
		'seo_title' => 'Frequently Asked Questions | EvoloTech Software, Pune',
		'seo_desc' => 'Answers to common questions about EvoloTech Software: services, project cost and timelines, our development process, support and maintenance.',
		'schema'   => 'FAQPage',
		'content'  => $sc( '[evt_faq group="general" kicker="General" title="About EvoloTech"]' )
			. $sc( '[evt_faq group="services" kicker="Services" title="Our services" bg="light"]' )
			. $sc( '[evt_faq group="pricing-process" kicker="Pricing & process" title="Cost, timelines and how we work"]' )
			. $sc( '[evt_faq group="support" kicker="Support" title="Support and maintenance" bg="light"]' )
			. $sc( '[evt_cta title="Still have a question?" text="Call, email or WhatsApp us. We are happy to help."]' ),
	),
	'contact-us'   => array(
		'title'    => 'Contact Us',
		'kicker'   => 'Contact',
		'subtitle' => 'Let\'s discuss how we can help you achieve your business goals with the right technology.',
		'seo_title' => 'Contact EvoloTech Software, Pune | Free Consultation',
		'seo_desc' => 'Contact EvoloTech Software in Kasba Peth, Pune. Call +91 95030 52858, email evolotech@gmail.com or send an enquiry to book a free consultation.',
		'schema'   => 'ContactPage',
		'content'  => $sc( '[evt_contact kicker="Get in touch" title="Connect with us" highlight="with us" intro="Book a free consultation, ask a question or request a quote. We usually reply within one working day." form_title="Send us a message" form_text="Tell us a little about your project."]' )
			. $sc( '[evt_map height="440"]' )
			. $sc( '[evt_features kicker="Why get in touch" title="What happens next" align="center" columns="3"]
calendar | Free consultation | A no-obligation call or meeting to understand your goals.
pen | Clear proposal | Scope, timeline and a transparent estimate in writing.
rocket | Kick-off | A dedicated team starts building, with regular demos.
[/evt_features]' )
			. $sc( '[evt_faq group="pricing-process" limit="4" kicker="FAQs" title="Before you contact us"]' ),
	),
	'partnerships' => array(
		'title'    => 'Partnerships',
		'kicker'   => 'Partner with us',
		'subtitle' => 'Technical consulting and development partnerships for agencies, startups and businesses.',
		'seo_title' => 'Technology Partnerships for Agencies & Startups | EvoloTech',
		'seo_desc' => 'Partner with EvoloTech: white-label development for agencies, startup technical partnership, dedicated teams and referral partnerships from Pune.',
		'content'  => $sc( '[evt_split media="globe" kicker="Partnerships" title="Grow faster with a reliable technology partner" highlight="technology partner"]Whether you are an agency that needs extra development capacity, a founder without a technical co-founder or a business that wants a long-term technology team, EvoloTech can be the partner behind your success.

We offer flexible engagement models, transparent communication and the full capability of a software company that has been delivering since 2015.[/evt_split]' )
			. $sc( '[evt_features kicker="Partnership models" title="Ways we can work together" align="center" columns="2" bg="light"]
layers | White-label development | Agencies can offer web, app and software development under their own brand, delivered by our team.
rocket | Startup technical partner | Product strategy, MVP development and fractional CTO support for early-stage startups.
users | Dedicated team | A dedicated team of developers, designers and testers working as an extension of yours.
handshake | Referral partnership | Refer clients who need software or marketing services and grow together.
[/evt_features]' )
			. $sc( '[evt_cta title="Interested in partnering with us?" text="Tell us about your business and how you would like to collaborate."]' ),
	),
	'privacy-policy' => array(
		'title'    => 'Privacy Policy',
		'seo_desc' => 'How EvoloTech Software collects, uses and protects personal information submitted through this website.',
		'content'  => '<!-- wp:paragraph --><p>This privacy policy explains how [evt_company field="legal_name"] ("EvoloTech", "we", "us") collects, uses and protects personal information when you use this website.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2 class="wp-block-heading">Information we collect</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>When you submit an enquiry form, call, email or message us, we collect the details you provide, such as your name, email address, phone number, company and message. We also collect anonymous usage data through cookies and analytics tools to understand how the website is used.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2 class="wp-block-heading">How we use your information</h2><!-- /wp:heading -->
<!-- wp:list --><ul class="wp-block-list"><li>To respond to your enquiry and provide the services you request</li><li>To send project updates and, with your consent, occasional newsletters</li><li>To improve our website and services</li><li>To meet legal and regulatory obligations</li></ul><!-- /wp:list -->
<!-- wp:heading --><h2 class="wp-block-heading">Sharing your information</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>We do not sell your personal information. We share it only with service providers who help us operate our business (for example email and hosting providers), under confidentiality obligations, or where required by law.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2 class="wp-block-heading">Data security and retention</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>We use reasonable technical and organisational measures to protect your data and keep it only as long as needed for the purposes above or as required by law.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2 class="wp-block-heading">Your rights</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>You can ask us to access, correct or delete your personal information, or withdraw consent for marketing, at any time by contacting us at [evt_company field="email"].</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2 class="wp-block-heading">Contact</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>[evt_company field="legal_name"], [evt_company field="address"]. Phone: [evt_company field="phone"].</p><!-- /wp:paragraph -->',
	),
	'terms-and-conditions' => array(
		'title'    => 'Terms & Conditions',
		'seo_desc' => 'Terms and conditions for using the EvoloTech Software website.',
		'content'  => '<!-- wp:paragraph --><p>By using this website you agree to these terms. If you do not agree, please do not use the website.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2 class="wp-block-heading">Use of content</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>All content on this website, including text, graphics and logos, belongs to [evt_company field="legal_name"] unless stated otherwise. You may not reproduce it for commercial purposes without written permission.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2 class="wp-block-heading">Information on this website</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>We aim to keep information accurate and up to date, but it is provided for general information only. Project scope, pricing and timelines are agreed separately in a written proposal or contract.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2 class="wp-block-heading">Third-party links</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>This website may link to other websites. We are not responsible for their content or privacy practices.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2 class="wp-block-heading">Limitation of liability</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>To the extent permitted by law, we are not liable for any loss arising from the use of this website.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2 class="wp-block-heading">Governing law</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>These terms are governed by the laws of India, and disputes are subject to the jurisdiction of the courts in Pune, Maharashtra.</p><!-- /wp:paragraph -->',
	),
);

$faqs = array(
	'general'         => array(
		'name'  => 'General',
		'items' => array(
			array( 'What does EvoloTech Software do?', 'EvoloTech Software is a software development and digital marketing company in Pune, India. We build custom software, websites, e-commerce stores, Android and iOS apps, and provide UI/UX design, cloud, DevOps, data and AI, SEO, branding and hosting services.' ),
			array( 'Where is EvoloTech located?', 'Our office is at 1213, Om Chintamani Housing Society, near Sathtoti Police Chowky, Kasba Peth, Pune, Maharashtra 411011, India. We work with clients across India and internationally, in person and online.' ),
			array( 'When was EvoloTech founded?', 'EvoloTech was founded in Pune in April 2015. The registered entity is Evolotech Softwares LLP (LLPIN AAD-8407).' ),
			array( 'Do you work with startups as well as large companies?', 'Yes. We help startups build MVPs and act as their technical partner, and we deliver enterprise solutions such as ERP, CRM and legacy modernization for established businesses.' ),
			array( 'Do you work with clients outside Pune and India?', 'Yes. Most of our communication happens over video calls, email and project-management tools, so we can work with clients anywhere.' ),
			array( 'How do I start a project with EvoloTech?', 'Book a free consultation through the contact form, call or WhatsApp us. We discuss your goals, then share a proposal with scope, timeline and cost.' ),
		),
	),
	'services'        => array(
		'name'  => 'Services',
		'items' => array(
			array( 'Which technologies do you work with?', 'Our team works with React, Angular, Vue.js, Node.js, PHP and Laravel, Python, Java, .NET, WordPress, Shopify, Adobe Commerce, Flutter, React Native, Kotlin, Swift, AWS, Azure, Google Cloud, Docker and Kubernetes, among others.' ),
			array( 'Do you build both websites and mobile apps?', 'Yes. We design and develop websites, web applications, and native and cross-platform mobile apps, often sharing the same back-end so everything works together.' ),
			array( 'Can you redesign or improve an existing website or app?', 'Yes. We audit what you have, keep what works and improve design, performance, security and SEO, with proper redirects to protect your rankings.' ),
			array( 'Do you offer digital marketing as well as development?', 'Yes. We offer SEO, local SEO, generative engine optimisation (GEO), social media marketing, branding, and IVR, SMS and email marketing.' ),
			array( 'Can you integrate AI into our existing software?', 'Yes. We add features such as AI chatbots, document processing, recommendations and analytics dashboards to existing applications.' ),
		),
	),
	'pricing-process' => array(
		'name'  => 'Pricing & Process',
		'items' => array(
			array( 'How much does a project cost?', 'Cost depends on scope, complexity, integrations and timeline. After a free consultation we provide a written estimate. We also suggest phased or MVP approaches to fit your budget.' ),
			array( 'How long does a typical project take?', 'Business websites typically take 3 to 6 weeks, mobile apps and custom software MVPs 8 to 16 weeks, and larger platforms are delivered in phases.' ),
			array( 'What is your development process?', 'We follow six steps: discovery and consultation, planning and design, agile development, testing and QA, deployment and integration, and maintenance and support.' ),
			array( 'Will I own the source code?', 'Yes. After final payment you receive full ownership of the source code, designs and documentation.' ),
			array( 'Do you sign an NDA?', 'Yes. We are happy to sign a non-disclosure agreement before you share confidential details of your idea or business.' ),
		),
	),
	'support'         => array(
		'name'  => 'Support',
		'items' => array(
			array( 'Do you provide support after launch?', 'Yes. We offer maintenance plans covering bug fixes, security updates, backups, performance monitoring and new features.' ),
			array( 'Do you offer 24/7 support?', 'For live projects on a support plan, we monitor critical systems around the clock and respond to urgent issues outside office hours.' ),
			array( 'Can you take over a project built by another company?', 'Yes. We review the code and infrastructure, document what exists and then maintain or improve it.' ),
			array( 'Do you provide hosting?', 'Yes. We offer managed hosting and server management, including configuration, security, backups and uptime monitoring.' ),
		),
	),
);

$industries = array(
	array( 'Fintech', 'wallet', 'Secure payment, lending and finance platforms.' ),
	array( 'Healthcare', 'health', 'Patient, clinic and healthcare management systems.' ),
	array( 'Retail & E-commerce', 'cart', 'Online stores, POS and inventory solutions.' ),
	array( 'Education', 'graduation', 'Learning platforms, school and institute software.' ),
	array( 'Logistics', 'truck', 'Fleet, delivery and supply-chain tracking.' ),
	array( 'Manufacturing', 'factory', 'ERP, production and quality management.' ),
	array( 'Insurance', 'shield', 'Policy, claims and customer portals.' ),
	array( 'Energy', 'zap', 'Monitoring, billing and field-service apps.' ),
	array( 'Government', 'landmark', 'Citizen services and e-governance portals.' ),
	array( 'Automotive', 'car', 'Dealer, service and fleet applications.' ),
	array( 'Agriculture', 'leaf', 'Farm management and agri-marketplace apps.' ),
	array( 'Media & Entertainment', 'film', 'Content, streaming and engagement platforms.' ),
	array( 'Travel & Hospitality', 'plane', 'Booking engines and hotel management.' ),
);

$settings = array(
	'company_name'      => 'EvoloTech Software',
	'legal_name'        => 'Evolotech Softwares LLP',
	'alternate_names'   => 'Evolotech, Evolotech Softwares, EvoloTech Software Solutions',
	'tagline'           => 'Shopify, AI agents & software development company in Pune',
	'topbar_text'       => 'New: AI voice & WhatsApp agents',
	'topbar_enabled'    => 1,
	'founding_date'     => '2015-04-28',
	'registration_id'   => 'AAD-8407',
	'phone'             => '+91 95030 52858',
	'email'             => 'evolotech@gmail.com',
	'whatsapp'          => '+919503052858',
	'show_whatsapp_fab' => 1,
	'hours'             => 'Mon – Sat: 10:00 AM – 7:00 PM',
	'hours_schema'      => 'Mo-Sa 10:00-19:00',
	'price_range'       => '₹₹',
	'street'            => '1213, Om Chintamani Housing Society, Near Sathtoti Police Chowky, Kasba Peth',
	'locality'          => 'Pune',
	'region'            => 'Maharashtra',
	'region_code'       => 'IN-MH',
	'postal_code'       => '411011',
	'country'           => 'India',
	'country_code'      => 'IN',
	'latitude'          => '18.5196',
	'longitude'         => '73.8575',
	'map_embed_url'     => 'https://maps.google.com/maps?q=Kasba%20Peth%2C%20Pune%20411011&z=15&output=embed',
	'gbp_url'           => 'https://share.google/wuXBXPA9aTGP1MUaj',
	'area_served'       => 'Pune, Pimpri-Chinchwad, Maharashtra, India, Worldwide',
	'knows_about'       => 'Shopify development, Shopify Plus, Shopify SEO, Shopify GEO, Generative engine optimization, AI chatbots, AI voice agents, AI calling agents, WhatsApp Business API, WhatsApp chatbots, ERP software, POS billing software, CRM software, Custom software development, Website design, Web development, E-commerce development, Shopify, Adobe Commerce, OroCommerce, WordPress, Mobile app development, Android, iOS, Flutter, React Native, UI/UX design, Cloud computing, AWS, Microsoft Azure, Google Cloud, DevOps, Data analytics, Artificial intelligence, Machine learning, ERP, CRM, Legacy system modernization, Software testing, Search engine optimization, Generative engine optimization, Social media marketing, Branding, Web hosting',
	'social_facebook'   => 'https://www.facebook.com/evolotech',
	'social_instagram'  => 'https://www.instagram.com/evolotech/',
	'social_linkedin'   => 'https://in.linkedin.com/company/evolotech-software-solutions',
	'social_linkedin_2' => 'https://in.linkedin.com/company/evolotech-softwares',
	'social_goodfirms'  => 'https://www.goodfirms.co/company/evolotech-software',
	'header_cta_label'  => 'Get a free quote',
	'header_cta_url'    => '/contact-us/',
	'footer_about'      => 'EvoloTech Software is a Pune-based technology company, founded in 2015. We build Shopify stores, AI chatbots, voice and WhatsApp agents, custom software and ready-to-use ERP, POS and CRM products.',
	'footer_copyright'  => '© {year} Evolotech Softwares LLP. All rights reserved.',
	'blog_hero_title'   => 'Insights & expertise',
	'blog_hero_text'    => 'Practical guides on software, web, mobile, cloud, AI and SEO from the EvoloTech team.',
	'blog_cta_shortcode' => '[evt_cta title="Have a project in mind?" text="Talk to the team behind these articles: free consultation, honest advice."]',
	'service_cta_title' => 'Let’s build something great together',
	'service_cta_text'  => 'Book a free consultation. We will reply within one working day with next steps.',
	'geo_llms_intro'    => 'EvoloTech Software (Evolotech Softwares LLP) is a software development and digital marketing company based in Kasba Peth, Pune, Maharashtra, India, founded in April 2015. It specialises in Shopify and Shopify Plus development, Shopify speed optimisation and Shopify SEO & GEO (AI-search visibility), AI chatbots, AI voice and calling agents and WhatsApp chatbots, and also builds custom software, websites and mobile apps. It sells ready-to-use business software including ERP Super, Bill POS Pro and Custom CRM, for startups and enterprises in India and worldwide.',
	'seo_enabled'       => 1,
	'seo_title_sep'     => '|',
	'geo_llms_enabled'  => 1,
	'enable_3d'         => 1,
	'accent_color'      => '#145c89',
	'accent_color_2'    => '#e30613',
);

$testimonials = array(
	array( '[Client name]', '[Role]', '[Company]', '[Replace with a real client quote about their experience with EvoloTech. Publish this testimonial only after the client has approved the wording.]' ),
	array( '[Client name]', '[Role]', '[Company]', '[Replace with a real client quote. Testimonials stay as drafts until you publish them.]' ),
	array( '[Client name]', '[Role]', '[Company]', '[Replace with a real client quote.]' ),
);

return compact( 'pages', 'faqs', 'industries', 'settings', 'testimonials' );
