<?php
/**
 * Seed content: client projects for the Portfolio page. Loaded only by the importer.
 * 'image' is the screenshot file in assets/demo/projects/ ('' = branded placeholder card).
 * 'status' => 'draft' keeps a project hidden until it is checked.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

return array(
	// Shopify e-commerce.
	array( 'Veera Saree', 'https://veerasaree.com/', array( 'Shopify E-commerce' ), 'Ethnic Wear', 'Shopify', 'veerasaree-com', 'Online saree boutique with festive collections and curated categories.', false ),
	array( 'Morrio', 'https://morrio.com/', array( 'Shopify E-commerce' ), 'Women’s Apparel', 'Shopify', 'morrio-com', 'Women’s leggings, pants and tops brand from Tiruppur, with shop-by-colour navigation.', false ),
	array( 'Kings Studio', 'https://kingsstudio.in/', array( 'Shopify E-commerce' ), 'Men’s Fashion', 'Shopify', 'kingsstudio-in', 'Mumbai men’s fashion label selling shirts, T-shirts, trousers and accessories online.', true ),
	array( 'Uptownie', 'https://uptownie.com/', array( 'Shopify E-commerce' ), 'Women’s Fashion', 'Shopify', 'uptownie-com', 'Trendy women’s clothing store for dresses, tops and co-ords with fast collection launches.', true ),
	array( 'Artisera', 'https://www.artisera.com/', array( 'Shopify E-commerce' ), 'Art & Collectibles', 'Shopify', 'artisera-com', 'Curated luxury marketplace for Indian art and collectibles, with exhibitions online.', false ),
	array( 'Zevana', 'https://zevana.co/', array( 'Shopify E-commerce' ), 'Jewellery', 'Shopify', 'zevana-co', 'Kundan, zircon and gold-plated jewellery store with seasonal sale campaigns.', false ),
	array( 'All That Desi', 'http://allthatdesi.com/', array( 'Shopify E-commerce' ), 'Fashion & Lifestyle', 'Shopify', '', 'Shopify store for Indian fashion and lifestyle products.', false, 'draft' ),
	array( 'Organic Spree', 'https://www.organicspree.in/', array( 'Shopify E-commerce' ), 'Health & Wellness', 'Shopify', 'organicspree-in', 'Organic wellness products store featuring tablets, powders and best sellers.', false ),
	array( 'TeeTalkies', 'https://teetalkies.com/', array( 'Shopify E-commerce' ), 'Apparel (Retail & Bulk)', 'Shopify', 'teetalkies-com', 'Premium blank T-shirts and hoodies with retail and bulk ordering.', false ),
	array( 'Nasale & Sons', 'https://nasaleandsons.com/', array( 'Shopify E-commerce' ), 'Retail', 'Shopify', '', 'Shopify store build for a retail brand.', false, 'draft' ),
	// E-commerce.
	array( 'Minari Jewellery', 'https://minarijewellery.in/', array( 'E-commerce' ), 'Jewellery', 'WooCommerce', 'minarijewellery-in', 'Elegant jewellery store with lifestyle-led product presentation.', false ),
	array( 'Luxepolis', 'https://www.luxepolis.com/', array( 'E-commerce' ), 'Luxury Resale', 'Custom e-commerce', 'luxepolis-com', 'Platform to buy and sell authentic pre-owned luxury watches and bags in India.', true ),
	array( 'Fizdi', 'https://www.fizdi.com/', array( 'E-commerce' ), 'Art Marketplace', 'Custom e-commerce', 'fizdi-com', 'Online art store with handmade paintings, artist collections and affordable prices.', true ),
	array( 'Ayurveda Pura', 'https://www.ayurvedapura.com/', array( 'E-commerce' ), 'Ayurvedic Products', 'Custom e-commerce', 'ayurvedapura-com', 'Ayurvedic wellness store for chyawanprash, ghee and supplements, shipping in the UK.', false ),
	array( 'IndustryNest Parts', 'https://www.industrynestparts.com/', array( 'E-commerce' ), 'Industrial B2B', 'Shopify', 'industrynestparts-com', 'B2B supplier store for machine tool parts and industrial accessories.', false ),
	// Informative websites.
	array( 'Rajyog Paints', 'https://rajyogpaints.com/', array( 'Informative Websites' ), 'Paints & Coatings', 'WordPress', 'rajyogpaints-com', 'Corporate website for a paint manufacturer with product catalogue and brand story.', false ),
	array( 'Alacritys', 'https://alacritys.in/', array( 'Informative Websites' ), 'Interior Design', 'WordPress', 'alacritys-in', 'Architecture and interior design firm website with portfolio and enquiry flow.', false ),
	array( 'Viare Gifts', 'http://viare.in/', array( 'Informative Websites' ), 'Corporate Gifting', 'WordPress', 'viare-in', 'Premium corporate gifting brand website with curated collections.', false ),
	array( 'Saswad Tours & Travels', 'https://saswad.com/', array( 'Informative Websites', 'Tours & Travels' ), 'Car Rental & Travel', 'WordPress', 'saswad-com', 'Pune car rental and airport transfer service with fleet and booking enquiries.', false ),
	array( 'Dream Smiles Clinic', 'https://www.dreamsmilesclinic.com/', array( 'Informative Websites' ), 'Healthcare (Dental)', 'WordPress', 'dreamsmilesclinic-com', 'Dental clinic website presenting advanced treatments and appointment booking.', false ),
	array( 'CNatives', 'https://www.cnatives.com/', array( 'Informative Websites' ), 'Technology', 'WordPress', 'cnatives-com', 'Technology company website presenting products, services and capabilities.', false ),
	array( 'Shree Astrology', 'https://shreeastrology.com/', array( 'Informative Websites' ), 'Astrology Services', 'WordPress', 'shreeastrology-com', 'Astrology consultancy website with services, consultations and contact options.', false ),
	// Tours & travels.
	array( 'Trekfit Adventures', 'https://www.trekfitadventures.com/', array( 'Tours & Travels' ), 'Adventure Travel', 'Custom', 'trekfitadventures-com', 'Trekking and adventure tour operator with tour search and booking.', true ),
	array( 'SeyWorld', 'https://www.seyworld.com/', array( 'Tours & Travels' ), 'Holiday Packages', 'Custom', 'seyworld-com', 'Seychelles holiday specialists with packages, essentials and enquiries.', true ),
	// Web apps & others.
	array( 'HeyHeart', 'https://heyheart.in/', array( 'Web Apps & Others' ), 'Web Platform', 'Custom', '', 'Custom web project delivered by EvoloTech.', false ),
	array( 'Locom', 'https://getlocom.com/', array( 'Web Apps & Others' ), 'Web Platform', 'Custom', '', 'Custom web platform delivered by EvoloTech.', false ),
	array( 'AutoCaps', 'http://autocaps.evolotech.com/', array( 'Web Apps & Others' ), 'Automotive', 'Custom web app', '', 'Custom web application for the automotive sector.', false, 'draft' ),
	array( 'Fame and Sun', 'https://www.fameandsun.com/', array( 'Web Apps & Others' ), 'Web Platform', 'Custom', '', 'Domain currently shows unrelated content: check before publishing.', false, 'draft' ),
);
