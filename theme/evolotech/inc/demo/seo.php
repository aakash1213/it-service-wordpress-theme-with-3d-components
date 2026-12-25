<?php
/**
 * SEO titles (max 60 characters) and meta descriptions (max 160 characters).
 * The first 20 come from the December 2026 SEO audit fix kit; the rest are shortened
 * versions of titles that were over 60 characters.
 *
 * Keys: "<post type>:<slug>". Values: [ title, description ]. An empty description keeps the existing one.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

return array(
	// From the audit fix kit.
	'page:home'                                   => array( 'Shopify, AI Agent & Software Company in Pune | EvoloTech', 'Pune software company since 2015: Shopify stores, AI chatbots, voice and WhatsApp agents, custom software, ERP, POS and CRM. Book a free consultation.' ),
	'page:about-us'                               => array( 'About EvoloTech: Pune Software Company Since 2015', 'EvoloTech Software was founded in Pune in 2015. Meet the company behind our Shopify, AI agent, custom software and ready-made ERP, POS and CRM products.' ),
	'page:shopify-development-agency'             => array( 'Shopify Development Agency in Pune | EvoloTech', 'Custom Shopify and Shopify Plus stores, themes, apps and migrations, optimised for speed, conversions and AI recommendations. Book a free consultation.' ),
	'page:ai-chatbot-development'                 => array( 'AI Chatbot Development for Business | EvoloTech', 'Website and app chatbots trained on your own content that answer questions, sell and book appointments 24/7. Talk to our Pune team about a custom AI chatbot.' ),
	'page:ai-voice-calling-agents'                => array( 'AI Voice & Calling Agents: English, Hindi, Marathi', 'Human-like AI voice agents that answer and make calls in English, Hindi and Marathi. See what they can automate and book a free consultation.' ),
	'page:whatsapp-chatbot-development'           => array( 'WhatsApp Chatbot Development (Business API) | EvoloTech', 'Catalogues, payments, order updates and AI replies on the official WhatsApp Business API. Sell, support and notify customers on WhatsApp.' ),
	'evt_service:custom-software-development'     => array( 'Custom Software Development Company in Pune | EvoloTech', 'Tailored software built around your workflows, from inventory and CRM systems to complete business platforms, with support from consultation to maintenance.' ),
	'evt_service:website-design-development'      => array( 'Website Design & Development in Pune | EvoloTech', 'Custom-designed, responsive, SEO-ready websites and web apps built by our Pune team. Book a free 30-minute consultation.' ),
	'evt_service:ecommerce-development'           => array( 'E-Commerce Development: Shopify, Adobe Commerce | EvoloTech', 'Secure, high-converting online stores on Shopify, Adobe Commerce (Magento), OroCommerce and WooCommerce, with payments, fast checkout and integrations.' ),
	'evt_service:mobile-app-development'          => array( 'Mobile App Development: Android, iOS, Flutter | EvoloTech', 'Android, iOS and cross-platform apps in Kotlin, Swift, Flutter and React Native, from UI/UX design and development to store launch and updates.' ),
	'evt_service:shopify-seo-geo'                 => array( 'Shopify SEO & GEO: Get Recommended by AI | EvoloTech', 'Shopify SEO plus generative engine optimisation (GEO): schema, AI-ready product feeds and content that help ChatGPT, Gemini and Perplexity recommend you.' ),
	'evt_service:shopify-store-optimization'      => array( 'Shopify Speed & Conversion Optimisation | EvoloTech', 'Shopify speed optimisation, Core Web Vitals fixes and conversion improvements for stores that load fast and sell more.' ),
	'evt_service:data-ai-solutions'               => array( 'Data & AI Solutions: Analytics, ML, Chatbots | EvoloTech', 'Analytics dashboards, machine learning, AI chatbots and automation that turn your data into decisions. Talk to our team.' ),
	'evt_service:enterprise-solutions'            => array( 'Enterprise ERP, CRM & HRMS Development | EvoloTech', 'ERP, CRM and HRMS development and integration that connect departments and streamline operations for growing businesses.' ),
	'evt_service:seo-digital-marketing'           => array( 'SEO & Digital Marketing Services in Pune | EvoloTech', 'Technical SEO, local SEO for Google Business Profile, content and digital marketing that help customers already searching for you find your business.' ),
	'evt_service:cloud-services'                  => array( 'Cloud Migration & Services (AWS, Azure, GCP) | EvoloTech', 'Cloud migration, infrastructure setup and cloud-native development on AWS, Microsoft Azure and Google Cloud that is scalable, reliable and cost-efficient.' ),
	'page:products'                               => array( 'Ready-Made Business Software: ERP, POS, CRM | EvoloTech', '15 cloud-based products you can start using this week: ERP Super, Bill POS Pro, Custom CRM and more, with setup, training and support.' ),
	'evt_product:erp-super'                       => array( 'ERP Super: All-in-One ERP for SMEs | EvoloTech', 'A compact, powerful ERP that brings accounts, inventory, purchase, sales and HR into one web dashboard for small and mid-sized businesses.' ),
	'evt_product:bill-pos-pro'                    => array( 'Bill POS Pro: GST Billing & POS Software | EvoloTech', 'Web-based billing and POS for busy stores: multi-counter support, advanced inventory tracking, barcode billing and GST-compliant invoices.' ),
	'page:contact-us'                             => array( 'Contact EvoloTech in Pune | Free Consultation', 'Book a free consultation, ask a question or request a quote. Call, WhatsApp or visit our Kasba Peth, Pune office, Mon-Sat, 10 AM-7 PM. We reply within a day.' ),

	// Shortened titles (were over 60 characters).
	'page:services'                               => array( 'IT Services in Pune: Shopify, AI & Software | EvoloTech', '' ),
	'page:clients'                                => array( 'Clients, Case Studies & Industries | EvoloTech', '' ),
	'page:blog'                                   => array( 'Blog: Software, Shopify, AI & SEO Insights | EvoloTech', 'Guides and insights on Shopify, AI chatbots and voice agents, custom software, mobile apps, SEO and GEO from the EvoloTech team in Pune.' ),
	'page:faqs'                                   => array( 'FAQs: Software, Shopify & AI Services | EvoloTech Pune', '' ),
	'page:privacy-policy'                         => array( 'Privacy Policy | EvoloTech Software', '' ),
	'page:terms-and-conditions'                   => array( 'Terms and Conditions | EvoloTech Software', 'The terms that apply when you use the EvoloTech Software website and our software, web, mobile app and digital marketing services.' ),
	'page:portfolio'                              => array( 'Portfolio: Shopify & Website Projects | EvoloTech Pune', '' ),
	'page:careers'                                => array( 'Careers at EvoloTech, Pune: Shopify, AI & Dev Jobs', '' ),
	'evt_service:ui-ux-design'                    => array( 'UI/UX Design Services in Pune | EvoloTech', '' ),
	'evt_service:legacy-system-modernization'     => array( 'Legacy System Modernization Services | EvoloTech', '' ),
	'evt_service:app-testing-qa'                  => array( 'Software Testing & QA Services | EvoloTech Pune', '' ),
	'evt_service:hosting-server-management'       => array( 'Managed Hosting & Server Management | EvoloTech Pune', '' ),
	'evt_service:software-consulting'             => array( 'Software & IT Consulting for Businesses | EvoloTech', '' ),
	'post:local-seo-checklist-pune-google-business-profile' => array( 'Local SEO Checklist for Pune: Google Business Profile', '' ),
	'post:native-vs-cross-platform-app-development'         => array( 'Native vs Cross-Platform Apps: Flutter, React Native, Swift', '' ),
	'post:shopify-vs-adobe-commerce-vs-orocommerce'         => array( 'Shopify vs Adobe Commerce vs OroCommerce: Compared', '' ),
	'post:custom-software-development-cost-factors'         => array( 'Custom Software Development Cost: Key Factors (Guide)', '' ),
	'post:legacy-system-modernization-refactor-replatform-rebuild' => array( 'Legacy Modernization: Refactor, Re-Platform or Rebuild?', '' ),
	'post:cloud-migration-guide-aws-azure-google-cloud'     => array( 'Cloud Migration Guide: AWS, Azure or Google Cloud?', '' ),
	'post:website-redesign-checklist'                       => array( 'Website Redesign Checklist: 12 Steps to Protect SEO', '' ),
);
