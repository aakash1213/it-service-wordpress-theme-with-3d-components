// All profile text lives here, so the PowerPoint version can reuse it.
const groups = [
  { id: 'shop', hue: 'red', name: 'Shopify and e-commerce', page: 4,
    title: 'Stores that sell, and that Google and AI can find',
    intro: 'We build new stores, repair slow ones and get your products recommended, on Shopify and every other major platform.',
    when: ['Your store is slow on mobile', 'Visitors come but do not buy', 'You are moving from another platform'],
    services: [
      ['Shopify development', 'Shopify and Shopify Plus stores, built for speed and conversion.', ['Store setup and redesigns', 'Custom themes', 'Shopify apps', 'Migrations', 'Integrations', 'Ongoing store management']],
      ['Shopify speed and conversion', 'More orders from the traffic you already have.', ['Speed audit and fix list', 'App and script clean-up', 'Theme optimisation', 'Product page improvements', 'Cart and checkout flow', 'Before and after data']],
      ['Shopify SEO and GEO', 'Help Google, ChatGPT, Gemini and Perplexity recommend your products.', ['Technical Shopify SEO', 'Product schema', 'AI-ready product data', 'Collection and product copy', 'Merchant Center feeds', 'Monthly tracking of mentions']],
      ['E-commerce development', 'B2C and B2B stores on Shopify, Adobe Commerce, OroCommerce and WooCommerce.', ['Platform selection', 'Secure payment gateways', 'Mobile-first checkout', 'Catalogue and stock sync', 'B2B price lists and quotes', 'Shipping and accounting links']],
    ] },
  { id: 'ai', hue: 'blue', name: 'AI and automation', page: 6,
    title: 'Every call, chat and message answered',
    intro: 'AI agents trained on your own content, and automation that takes repeat work off your team.',
    when: ['Leads go cold before anyone replies', 'Your team answers the same questions all day', 'Reports are still made by hand'],
    services: [
      ['AI chatbots', 'Trained on your business, for your website, app and support desk.', ['Answers from your own content', 'Lead capture', 'Appointment booking', 'Live around the clock']],
      ['Voice and AI calling agents', 'Natural phone calls in English, Hindi and Marathi.', ['Inbound call answering', 'Outbound calls', 'Lead qualification', 'Bookings and follow-ups']],
      ['WhatsApp chatbots', 'Sell, support and notify on the WhatsApp Business API.', ['AI replies', 'Catalogues and payments', 'Order updates', 'Broadcast campaigns', 'Shopify integration', 'CRM integration']],
      ['Data and AI solutions', 'Turn the data you already collect into decisions.', ['Dashboards and reports', 'Data pipelines', 'Forecasting models', 'Document processing', 'Workflow automation', 'AI in existing software']],
      ['IVR, SMS and email', 'Messages that go out automatically and reach people.', ['IVR call menus and routing', 'OTPs and reminders', 'Promotional SMS with DLT', 'Email newsletters and drips', 'CRM and app integration', 'Delivery reports']],
    ] },
  { id: 'soft', hue: 'blue', name: 'Software and apps', page: 8,
    title: 'Software that fits how you already work',
    intro: 'Websites, mobile apps and business systems, designed, built and tested by the same team.',
    when: ['The business runs on spreadsheets', 'Your website or app feels dated', 'Your old system cannot connect to new tools'],
    services: [
      ['Custom software', 'Built around your workflows, from inventory to full SaaS products.', ['Discovery and scoping', 'Scalable architecture', 'System integration', 'Workflow automation', 'MVPs for startups', 'Maintenance']],
      ['Websites', 'Fast, responsive sites that turn visitors into enquiries.', ['Custom design', 'WordPress, Drupal, Joomla', 'React, Angular, Vue.js', 'PHP, Python, Node.js', 'Client portals', 'SEO-ready pages']],
      ['Mobile apps', 'For Android, iOS or both, from design to store launch.', ['Kotlin and Java', 'Swift', 'Flutter', 'React Native', 'APIs and admin panels', 'Store launch and updates']],
      ['UI/UX design', 'Interfaces people can use without being shown how.', ['User research', 'Wireframes and prototypes', 'Visual design', 'Design systems', 'Usability testing', 'Accessibility']],
      ['ERP, CRM and HRMS', 'Connected systems for sales, stock, finance and people.', ['Custom ERP', 'CRM development', 'Attendance and payroll', 'Supply chain', 'Tally and SAP integration', 'Role-based dashboards']],
      ['Legacy modernisation', 'Move old systems forward without stopping work.', ['Code and architecture audit', 'Re-engineering', 'New interfaces', 'Data migration', 'Cloud migration', 'Security hardening']],
      ['Testing and QA', 'For products we build and products others build.', ['Functional testing', 'Automated regression', 'Load and speed testing', 'Security testing', 'Usability testing', 'Real devices and browsers']],
    ] },
  { id: 'grow', hue: 'red', name: 'Cloud, growth and support', page: 10,
    title: 'Kept online, and easy to find',
    intro: 'The servers your business runs on, the marketing that brings people to it, and advice before you spend.',
    when: ['Your site is slow or often down', 'Customers cannot find you on Google or ChatGPT', 'Releases are manual and risky'],
    services: [
      ['SEO and digital marketing', 'Found on Google, on Maps and in AI answers.', ['Technical SEO', 'Local SEO and Google Business', 'GEO for AI search', 'Content strategy', 'Google Ads and Meta Ads', 'Monthly reports']],
      ['Branding and social media', 'A brand people remember, from the name to the packaging.', ['Names and logos', 'Brand guidelines', 'Packaging design', 'Posts, reels and graphics', 'Page management', 'Paid social campaigns']],
      ['Cloud services', 'AWS, Microsoft Azure and Google Cloud, chosen for your needs.', ['Cloud migration', 'Infrastructure setup', 'Cloud-native apps', 'Cost optimisation', 'Backup and recovery', 'Managed cloud']],
      ['DevOps', 'Ship more often, with fewer surprises.', ['CI/CD pipelines', 'Docker and Kubernetes', 'Infrastructure as code', 'Monitoring and alerts', 'Safe rollbacks', 'Team training']],
      ['Hosting and servers', 'Fast, secure servers you do not have to think about.', ['Server setup', 'Firewalls and malware scans', 'Updates and patches', 'Daily backups', 'SSL and business email', 'Uptime monitoring']],
      ['Software consulting', 'Plain advice before you invest, even if we do not sell the answer.', ['Technology strategy', 'Architecture reviews', 'Feasibility studies', 'Startup tech partner', 'Build or buy decisions', 'Vendor and cost comparison']],
    ] },
];
const products = [
  ['Retail and billing', [
    ['Bill POS Pro', 'GST billing for busy counters, with barcodes and multi-counter support'],
    ['Supermart', 'Thousands of SKUs, expiry dates and weighing scales'],
    ['Garment POS', 'Sizes, colours and barcodes, wholesale and retail'],
    ['Resto POS', 'Tables, kitchen order tickets and restaurant billing'],
    ['Bill POS', 'Quick, simple billing for small shops'],
    ['Shoppy', 'Light billing and stock for a single shop']]],
  ['Enterprise', [
    ['ERP Super', 'Accounts, inventory, purchase, sales and HR in one dashboard'],
    ['Custom CRM', 'Capture leads, automate follow-ups and track every deal'],
    ['HRM & Payroll', 'Attendance, payroll, leave and employee self-service'],
    ['Industry Pro', 'Raw material, production stages and supply chain']]],
  ['Industry solutions', [
    ['HOS Hospital Management', 'Patient records, appointments, pharmacy and billing'],
    ['Hospitality Suite', 'Room bookings, front desk, guest billing and housekeeping'],
    ['Transpo', 'Vehicles, drivers, dispatch and trip billing'],
    ['Tourism', 'Itineraries, client bookings and vendor payments'],
    ['NGO Software', 'Donors, campaigns, receipts and reports']]],
];
const work1 = [['Kings Studio','Men’s fashion','kingsstudio.in','kingsstudio-in'],['Uptownie','Women’s fashion','uptownie.com','uptownie-com'],['Morrio','Women’s apparel','morrio.com','morrio-com'],['Artisera','Art and collectibles','artisera.com','artisera-com'],['Zevana','Jewellery','zevana.co','zevana-co'],['Organic Spree','Health and wellness','organicspree.in','organicspree-in'],['Veera Saree','Ethnic wear','veerasaree.com','veerasaree-com'],['TeeTalkies','Retail and bulk apparel','teetalkies.com','teetalkies-com'],['IndustryNest Parts','B2B industrial parts','industrynestparts.com','industrynestparts-com']];
const work2 = [['Luxepolis','Pre-owned luxury resale','luxepolis.com','luxepolis-com'],['Fizdi','Online art marketplace','fizdi.com','fizdi-com'],['Ayurveda Pura','Wellness store, UK','ayurvedapura.com','ayurvedapura-com'],['Dream Smiles Clinic','Dental clinic','dreamsmilesclinic.com','dreamsmilesclinic-com'],['Alacritys','Architecture and interiors','alacritys.in','alacritys-in'],['Rajyog Paints','Paints and coatings','rajyogpaints.com','rajyogpaints-com'],['Minari Jewellery','Jewellery','minarijewellery.in','minarijewellery-in'],['Trekfit Adventures','Treks and adventure tours','trekfitadventures.com','trekfitadventures-com'],['SeyWorld','Seychelles holidays','seyworld.com','seyworld-com']];
module.exports = { groups, products, work1, work2 };
