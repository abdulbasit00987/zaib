<?php
/**
 * MR ZAIB blog: one article per perfume, added by the theme
 * (Posts > MR ZAIB Blogs, and automatically once after the update).
 *
 * @package MR_ZAIB
 */

defined( 'ABSPATH' ) || exit;

define( 'MRZAIB_BLOG_V', 14 );

/** Fragrance-notes block used inside the articles. */
function mrzaib_blog_notes_html( $top, $heart, $base ) {
	$out = '<div class="mzb-notes">';
	foreach ( array( array( 'Top Notes', 'The first impression', $top ), array( 'Heart Notes', 'The character', $heart ), array( 'Base Notes', 'The lasting trail', $base ) ) as $n ) {
		$out .= '<div class="mzb-note"><span class="mzb-note-k">' . $n[0] . '</span><strong>' . $n[2] . '</strong><em>' . $n[1] . '</em></div>';
	}
	return $out . '</div>';
}

/** FAQ block (native <details>, no JS). */
function mrzaib_blog_faq_html( $faqs ) {
	$out = '<h2>Frequently Asked Questions</h2><div class="mzb-faq">';
	foreach ( $faqs as $q => $a ) {
		$out .= '<details><summary>' . $q . '</summary><p>' . $a . '</p></details>';
	}
	return $out . '</div>';
}

/** Shared "make it last" tips, with one tip that belongs to the perfume. */
function mrzaib_blog_tips_html( $name, $extra ) {
	return '<h2>How to Make ' . $name . ' Last Longer</h2><ul>'
		. '<li><strong>Spray on moisturised skin.</strong> Perfume holds better on hydrated skin, so apply after a shower and an unscented lotion.</li>'
		. '<li><strong>Use pulse points.</strong> Neck, wrists, chest and behind the ears are warm spots that lift the scent through the day.</li>'
		. '<li><strong>Do not rub your wrists.</strong> Rubbing breaks the top notes and makes the opening fade faster.</li>'
		. '<li><strong>A light mist on clothes.</strong> Fabric holds fragrance for hours. Spray from about 15 cm and test on a hidden spot first.</li>'
		. '<li>' . $extra . '</li>'
		. '<li><strong>Store it right.</strong> Keep the bottle in its box, away from sunlight, heat and the bathroom.</li></ul>';
}

/** Shop button inside an article; the link is made when the page loads, so it always points to this site. */
function mrzaib_blog_cta_html( $slug, $name ) {
	return '[mrzaib_shop_button product="' . esc_attr( $slug ) . '" label="Shop ' . esc_attr( $name ) . ' now"]';
}

add_shortcode( 'mrzaib_shop_button', function ( $a ) {
	$a    = shortcode_atts( array( 'product' => '', 'label' => 'Shop now' ), $a );
	$p    = $a['product'] ? get_page_by_path( sanitize_title( $a['product'] ), OBJECT, 'product' ) : null;
	$link = $p && 'publish' === $p->post_status ? get_permalink( $p ) : home_url( '/shop/' );
	return '<p class="mzb-cta"><a class="btn" href="' . esc_url( $link ) . '">' . esc_html( $a['label'] ) . '</a></p>';
} );

/** The articles. 'product' = product slug the article is about. */
function mrzaib_blog_posts() {
	return array(
		array(
			'slug'    => 'kahn-vahl-fresh-aquatic-perfume-for-men',
			'title'   => 'Kahn-vahl: The Fresh Aquatic Unisex Perfume for Pakistani Summers',
			'product' => 'kahn-vahl-perfume',
			'name'    => 'Kahn-vahl',
			'image'   => 'blog-kahn-vahl.jpg',
			'alt'     => 'Kahn-vahl fresh aquatic unisex perfume for men and women by MR ZAIB blue bottle',
			'excerpt' => 'Cool coconut water, polished jasmine and iris, and a warm vanilla, sandalwood and amber base. Here is why Kahn-vahl is the easiest unisex signature scent for men and women on hot days, at the office and on evenings out.',
			'tags'    => array( 'Kahn-vahl', 'Unisex Perfume', 'Perfume for Men and Women', 'Summer Perfume', 'Aquatic Perfume', 'Office Perfume' ),
			'seo'     => array( 'Kahn-vahl Unisex Perfume: Notes, Longevity & When to Wear | MR ZAIB', 'Kahn-vahl by MR ZAIB is a fresh aquatic unisex perfume for men and women with coconut water, jasmine, iris, vanilla, sandalwood and amber. Notes, occasions and tips.', 'Kahn-vahl perfume' ),
			'body'    => array(
				'intro' => '<p>When the temperature in Karachi or Lahore climbs past 40, heavy perfumes start to feel like a wool coat. That is exactly the gap <strong>Kahn-vahl by MR ZAIB</strong> was made to fill: a <strong>fresh aquatic unisex perfume for men and women</strong> that stays clean and cool at noon, yet still feels refined when you walk into a dinner at night.</p><p>It comes in a deep blue 50ml bottle with a gold crown cap, and the scent matches the look: calm, confident and quietly luxurious.</p>',
				'notes' => array( 'Coconut Water', 'Jasmine, Iris', 'Vanilla, Sandalwood, Amber' ),
				'story' => '<h2>What Kahn-vahl Smells Like</h2><p>The first spray is pure refreshment. <strong>Coconut water</strong> is not the sweet, sun-cream coconut you might expect. It is light, watery and slightly milky, like the first sip from a fresh green coconut on a hot afternoon.</p><p>Within minutes the heart opens. <strong>Jasmine</strong> adds a soft white-floral glow, and <strong>iris</strong> gives a powdery, polished finish that makes the perfume feel expensive rather than sporty. This is where Kahn-vahl moves from "fresh" to "classy".</p><p>The dry-down is where it earns its place as a long lasting perfume. <strong>Sandalwood</strong> brings creamy wood, <strong>vanilla</strong> adds a gentle sweetness, and <strong>amber</strong> wraps everything in warmth. Hours later, people near you notice a clean, warm trail rather than a loud cloud.</p>',
				'wear'  => '<h2>When to Wear Kahn-vahl</h2><ul><li><strong>Office and university:</strong> fresh, non-intrusive and safe in closed rooms.</li><li><strong>Summer days:</strong> the aquatic opening feels cooling in humid weather.</li><li><strong>Casual dinners and date nights:</strong> the vanilla and amber base gives it a warm, close-to-skin finish.</li><li><strong>Gifting:</strong> the blue crystal-cut bottle looks premium on any shelf, a safe gift for a brother, sister, husband, wife or friend.</li><li><strong>Couples:</strong> one fresh bottle both partners can share.</li></ul>',
				'tip'   => '<strong>Two to three sprays are enough for the office.</strong> Save a fourth spray on the chest for evenings, where the warm base can shine.',
				'faq'   => array(
					'Is Kahn-vahl a summer perfume?' => 'Yes. Its coconut-water opening is fresh and watery, which makes it ideal for hot Pakistani summers, while the amber base keeps it wearable all year.',
					'Is Kahn-vahl for men or women?' => 'Both. Kahn-vahl is a unisex perfume: the fresh coconut water and woods suit men, and the jasmine, iris and vanilla suit women.',
					'Is Kahn-vahl good for the office?' => 'It is one of the safest office scents in the MR ZAIB range: clean, polished and never overpowering in closed rooms.',
					'How long does Kahn-vahl last?' => 'Longevity depends on skin and weather. Applied on moisturised pulse points, the warm sandalwood, vanilla and amber base stays with you for many hours.',
				),
				'end'   => '<h2>The Verdict</h2><p>If you want one bottle that handles heat, meetings and evenings without a second thought, <strong>Kahn-vahl</strong> is the easiest choice in the MR ZAIB collection. Fresh first, elegant always, and warm enough to be remembered.</p>',
			),
		),
		array(
			'slug'    => 'arvon-unisex-perfume-for-evenings-and-weddings',
			'title'   => 'Arvon: A Bold Perfume for Men for Evenings, Parties and Wedding Season',
			'product' => 'arvon-perfume',
			'name'    => 'Arvon',
			'image'   => 'blog-arvon.jpg',
			'alt'     => 'Arvon long lasting perfume for men by MR ZAIB black bottle',
			'excerpt' => 'Juicy pineapple and spice, a bouquet of rose, jasmine and orchid, and a deep cacao and vanilla base. Arvon is the MR ZAIB scent for men made to be noticed.',
			'tags'    => array( 'Arvon', 'Perfume for Men', 'Men Perfume Pakistan', 'Wedding Perfume', 'Party Perfume', 'Evening Perfume' ),
			'seo'     => array( 'Arvon Perfume for Men: Notes, Occasions & Tips | MR ZAIB Blog', 'Arvon by MR ZAIB is a bold perfume for men with pineapple, spice, rose, jasmine, cacao, vanilla and amber. Perfect for evenings, parties and weddings.', 'Arvon perfume for men' ),
			'body'    => array(
				'intro' => '<p>Some perfumes whisper. <strong>Arvon</strong> makes an entrance. Created by <strong>MR ZAIB</strong> as a <strong>long lasting perfume for men</strong>, it is rich, fruity, spicy and warm, built for nights when you want people to ask, "What are you wearing?"</p><p>From mehndi functions to late dinners and winter parties, Arvon is the bottle to reach for when the occasion deserves more than a simple fresh scent.</p>',
				'notes' => array( 'Pineapple, Nutmeg, Cinnamon, Red Apple, Plum, Pepper, Cassia, Bitter Orange', 'Magnolia, Orchid, Lily-of-the-Valley, Jasmine, Moroccan Rose, Iris', 'Cacao, Vanilla, White Musk, Amber, Sandalwood, Cedar' ),
				'story' => '<h2>What Arvon Smells Like</h2><p>The opening is a burst of energy. Juicy <strong>pineapple, red apple and plum</strong> meet warm <strong>cinnamon, nutmeg and pepper</strong>, with a bright twist of <strong>bitter orange</strong>. It is fruity without being childish and spicy without being harsh.</p><p>As it settles, a full floral heart appears: <strong>magnolia, orchid, jasmine and Moroccan rose</strong>, smoothed by powdery <strong>iris</strong>. This is the part that gives Arvon its refined, modern edge, elegant without losing its masculine confidence.</p><p>The base is pure comfort and luxury: dark <strong>cacao</strong>, creamy <strong>vanilla</strong>, soft <strong>white musk</strong>, glowing <strong>amber</strong> and the dry woods of <strong>sandalwood and cedar</strong>. It is a gourmand, woody trail that lingers on clothes long after the night ends.</p>',
				'wear'  => '<h2>When to Wear Arvon</h2><ul><li><strong>Weddings and functions:</strong> rich enough to stand out in a crowded hall.</li><li><strong>Evening parties and dinners:</strong> the cacao and vanilla base feels warm and inviting.</li><li><strong>Winter:</strong> spice and amber bloom beautifully in cool weather.</li><li><strong>Gifting:</strong> a bold, luxurious gift for husbands, brothers and friends.</li></ul>',
				'tip'   => '<strong>Go easy in the daytime.</strong> Arvon is powerful. One spray on the neck and one on the chest is plenty for the day; add a third for evening events.',
				'faq'   => array(
					'Is Arvon for men or women?' => 'Arvon is a perfume for men. Its fruity spice, warm woods and cacao-vanilla base are made for him, with a refined floral heart that keeps it elegant.',
					'Is Arvon good for weddings?' => 'Yes. Its rich spicy-floral opening and warm cacao, vanilla and amber base make it one of the best MR ZAIB choices for weddings and evening events.',
					'Can I wear Arvon in summer?' => 'You can, especially at night. In hot daytime weather, use fewer sprays because the warm base becomes stronger in heat.',
				),
				'end'   => '<h2>The Verdict</h2><p><strong>Arvon</strong> is for people who like their perfume to be part of the outfit. Fruity, spicy, floral and deeply warm, it is the MR ZAIB scent for nights you want to remember.</p>',
			),
		),
		array(
			'slug'    => 'zay-ab-oriental-frankincense-perfume-for-men',
			'title'   => 'Zay-ab: An Oriental Frankincense Perfume for Women Who Love Depth',
			'product' => 'zay-ab-perfume',
			'name'    => 'Zay-ab',
			'image'   => 'blog-zay-ab.jpg',
			'alt'     => 'Zay-ab oriental perfume for women by MR ZAIB red bottle',
			'excerpt' => 'Sparkling aldehydes and rose open into smoky frankincense and labdanum, then settle on musk, benzoin and ambergris. Zay-ab is MR ZAIB\'s oriental signature for women.',
			'tags'    => array( 'Zay-ab', 'Oriental Perfume', 'Perfume for Women', 'Ladies Perfume', 'Frankincense Perfume', 'Winter Perfume' ),
			'seo'     => array( 'Zay-ab Oriental Perfume for Women: Notes & Occasions | MR ZAIB Blog', 'Zay-ab by MR ZAIB is a long lasting oriental perfume for women with aldehydes, rose, frankincense, labdanum, white musk, benzoin and ambergris.', 'Zay-ab perfume' ),
			'body'    => array(
				'intro' => '<p>Oriental perfumes have deep roots in our culture: incense at home, resins in old attar shops, warm ambers at Eid. <strong>Zay-ab by MR ZAIB</strong> takes that heritage and turns it into a modern, <strong>long lasting oriental perfume for women</strong> that feels at home with a formal dress as much as with a shalwar kameez or dupatta.</p>',
				'notes' => array( 'Aldehydes, Lily of the Valley, Rose', 'Frankincense, Mystikal, Labdanum', 'White Musk, Benzoin, Ambergris' ),
				'story' => '<h2>What Zay-ab Smells Like</h2><p>Zay-ab opens with a bright, clean sparkle. <strong>Aldehydes</strong> give a crisp, fizzy, powdery-clean sparkle, softened by <strong>lily of the valley</strong> and a touch of <strong>rose</strong>.</p><p>Then the character shows. <strong>Frankincense</strong> brings a smoky, resinous, almost spiritual warmth, and <strong>labdanum</strong> adds a rich, leathery amber depth. The <strong>mystikal</strong> accord makes the heart feel mysterious and smooth rather than heavy.</p><p>The base is soft and lasting: clean <strong>white musk</strong>, sweet balsamic <strong>benzoin</strong> and the salty, skin-like glow of <strong>ambergris</strong>. It sits close to the skin and stays there, the kind of trail that is noticed in a hug.</p>',
				'wear'  => '<h2>When to Wear Zay-ab</h2><ul><li><strong>Jummah, Eid and family gatherings:</strong> the incense heart feels traditional and respectful.</li><li><strong>Weddings and formal evenings:</strong> royal and elegant with a lehenga, saree or evening dress.</li><li><strong>Autumn and winter:</strong> resins and amber shine in cool air.</li><li><strong>Office in cooler months:</strong> two sprays give a quiet, confident aura.</li></ul>',
				'tip'   => '<strong>Spray on fabric for the incense effect.</strong> A light mist on a dupatta or shawl keeps the frankincense heart noticeable for the whole evening.',
				'faq'   => array(
					'What is an oriental perfume?' => 'Oriental (or amber) perfumes are built on warm notes such as resins, incense, amber, vanilla and musk. Zay-ab is an oriental scent centred on frankincense and labdanum.',
					'Is Zay-ab a perfume for women?' => 'Yes. Zay-ab is an oriental perfume for women, with rose and lily of the valley on top and a warm frankincense, musk and ambergris base.',
					'Is Zay-ab suitable for Eid?' => 'Yes. Its frankincense, benzoin and ambergris give it a festive, traditional warmth that suits Eid and family occasions.',
					'Is Zay-ab strong?' => 'It has a clear presence but a smooth, close-to-skin base. Two to three sprays are enough for most occasions.',
				),
				'end'   => '<h2>The Verdict</h2><p>If fresh perfumes feel too simple and heavy ouds feel too much, <strong>Zay-ab</strong> sits perfectly in between: bright at first, smoky and resinous at heart, warm and soft to the end.</p>',
			),
		),
		array(
			'slug'    => 'hoor-fruity-floral-perfume-for-women',
			'title'   => 'Hoor: A Fruity Floral Perfume for Women That Feels Like Spring',
			'product' => 'hoor-perfume',
			'name'    => 'Hoor',
			'image'   => 'blog-hoor.jpg',
			'alt'     => 'Hoor floral perfume for women by MR ZAIB pink bottle',
			'excerpt' => 'Black currant, pineapple and red apple open into a bouquet of rose, freesia and peony, resting on soft musk, iris and sandalwood. Meet Hoor, the feminine favourite of MR ZAIB.',
			'tags'    => array( 'Hoor', 'Perfume for Women', 'Floral Perfume', 'Fruity Perfume', 'Gift for Her' ),
			'seo'     => array( 'Hoor Floral Perfume for Women: Notes & Gift Guide | MR ZAIB Blog', 'Hoor by MR ZAIB is a long lasting fruity floral perfume for women with black currant, pineapple, rose, freesia, peony, musk, iris and sandalwood.', 'Hoor perfume for women' ),
			'body'    => array(
				'intro' => '<p><strong>Hoor</strong> means a heavenly beauty, and MR ZAIB designed this <strong>fruity floral perfume for women</strong> to feel exactly that way: bright, graceful and effortlessly pretty. In its soft pink bottle with a gold collar, it is the kind of perfume that becomes a daily habit.</p>',
				'notes' => array( 'Black Currant, Pineapple, Orange, Red Apple', 'Rose, Freesia, Peony', 'Musk, Iris, Sandalwood' ),
				'story' => '<h2>What Hoor Smells Like</h2><p>The opening is juicy and joyful. Tart <strong>black currant</strong>, sweet <strong>pineapple</strong>, sparkling <strong>orange</strong> and crisp <strong>red apple</strong> create a fresh fruit-basket brightness that lifts the mood instantly.</p><p>The heart is a romantic bouquet: velvety <strong>rose</strong>, airy <strong>freesia</strong> and lush <strong>peony</strong>. It is feminine and elegant without ever feeling old-fashioned or heavy.</p><p>Finally, Hoor settles into a soft, skin-like base of clean <strong>musk</strong>, powdery <strong>iris</strong> and creamy <strong>sandalwood</strong>. The result is a gentle, lasting trail that feels like your own skin, only better.</p>',
				'wear'  => '<h2>When to Wear Hoor</h2><ul><li><strong>Everyday wear:</strong> fresh and light enough for university, work and errands.</li><li><strong>Brunches and day events:</strong> the fruity opening feels cheerful and bright.</li><li><strong>Bridal showers and dholkis:</strong> pretty, feminine and crowd-pleasing.</li><li><strong>Gifting:</strong> a safe, loved gift for a sister, wife, mother or friend.</li></ul>',
				'tip'   => '<strong>Try a hair mist.</strong> Spray once into the air and walk through it, or lightly onto a hairbrush. Hair carries floral notes beautifully as you move.',
				'faq'   => array(
					'Is Hoor a sweet perfume?' => 'Hoor is fruity and floral rather than sugary. The black currant and apple opening is fresh, and the base is soft musk and sandalwood.',
					'Is Hoor a good gift for women?' => 'Yes. Its fruity floral character is easy to love, and the pink bottle with gold details looks beautiful as a gift.',
					'Can I wear Hoor every day?' => 'Absolutely. Hoor is light, fresh and polite in closed spaces, which makes it an ideal everyday perfume.',
				),
				'end'   => '<h2>The Verdict</h2><p><strong>Hoor</strong> is spring in a bottle: juicy fruits, a romantic bouquet and a soft, clean finish. If you are looking for a feminine signature scent that never feels too much, start here.</p>',
			),
		),
		array(
			'slug'    => 'kireza-fruity-marine-perfume-for-women',
			'title'   => 'Kireza: The Fruity Marine Perfume for Women Who Love Fresh, Clean Scents',
			'product' => 'kireza-perfume',
			'name'    => 'Kireza',
			'image'   => 'blog-kireza.jpg',
			'alt'     => 'Kireza fruity marine perfume for women by MR ZAIB',
			'excerpt' => 'Raspberry and rose meet a cool sea breeze of seaweed and calone, finishing on musk, ambroxan and cedar. Kireza is fresh, fruity and modern, made for women who like a clean trail.',
			'tags'    => array( 'Kireza', 'Perfume for Women', 'Marine Perfume', 'Fresh Perfume', 'Summer Perfume' ),
			'seo'     => array( 'Kireza Fruity Marine Perfume for Women | MR ZAIB Blog', 'Kireza by MR ZAIB is a long lasting fruity marine perfume for women with raspberry, rose, black currant, seaweed, calone, musk, ambroxan and cedar.', 'Kireza perfume' ),
			'body'    => array(
				'intro' => '<p>Not every woman wants a heavy floral. Some prefer a scent that feels like a fresh breeze at Clifton beach with a basket of berries in hand. That is <strong>Kireza by MR ZAIB</strong>, a <strong>fruity marine perfume for women</strong> that is clean, modern and surprisingly long lasting.</p>',
				'notes' => array( 'Raspberry, Rose, Black Currant', 'Seaweed, Calone, Hedione', 'Musk, Ambroxan, Cedar' ),
				'story' => '<h2>What Kireza Smells Like</h2><p>Kireza opens bright and playful: sweet-tart <strong>raspberry</strong>, juicy <strong>black currant</strong> and a fresh <strong>rose</strong>. It is fruity, but the rose keeps it elegant.</p><p>Then the sea rolls in. <strong>Seaweed</strong> and <strong>calone</strong> create a cool, salty, ocean-air freshness, while <strong>hedione</strong> adds a radiant, jasmine-like glow that makes the whole scent feel airy and luminous.</p><p>The base is modern and clean: soft <strong>musk</strong>, the mineral, skin-hugging warmth of <strong>ambroxan</strong> and dry <strong>cedar</strong>. It leaves a fresh, polished trail that lasts well beyond the first few hours.</p>',
				'wear'  => '<h2>When to Wear Kireza</h2><ul><li><strong>Hot, humid days:</strong> the marine heart feels instantly cooling.</li><li><strong>Office and classes:</strong> fresh and clean, never overpowering.</li><li><strong>Beach trips and travel:</strong> it matches sea air perfectly.</li><li><strong>Gym and active days:</strong> a light spray afterwards feels refreshing.</li></ul>',
				'tip'   => '<strong>Layer it lightly.</strong> Marine notes are airy, so a spray on the neck plus one on a scarf keeps the freshness around you longer.',
				'faq'   => array(
					'What is a marine perfume?' => 'Marine (aquatic) perfumes use notes such as calone and seaweed to recreate sea air and water. Kireza combines them with raspberry and rose for a fruity, feminine twist.',
					'Is Kireza good for summer?' => 'Yes. Its seaweed and calone heart is cool and refreshing, ideal for Pakistani summers.',
					'Is Kireza only for women?' => 'It is designed for women, but its clean marine and cedar character can also be enjoyed by anyone who loves fresh scents.',
				),
				'end'   => '<h2>The Verdict</h2><p><strong>Kireza</strong> is fresh, fruity and quietly confident. If you love the feeling of clean sea air and want a perfume that still turns heads, Kireza is your bottle.</p>',
			),
		),
		array(
			'slug'    => 'oud-x-fresh-oud-perfume-for-men-and-women',
			'title'   => 'OUD X: A Fresh Take on Oud for Men and Women',
			'product' => 'oud-x-perfume',
			'name'    => 'OUD X',
			'image'   => 'blog-oud-x.jpg',
			'alt'     => 'OUD X long lasting unisex oud perfume by MR ZAIB',
			'excerpt' => 'Oud does not have to be heavy. OUD X opens with aquatic bergamot and citrus, warms up with cinnamon and apple, and dries down to ambergris, musk and rich woods.',
			'tags'    => array( 'OUD X', 'Oud Perfume', 'Unisex Perfume', 'Woody Perfume', 'Long Lasting Perfume' ),
			'seo'     => array( 'OUD X Unisex Oud Perfume: A Fresh Woody Oud | MR ZAIB Blog', 'OUD X by MR ZAIB is a long lasting unisex oud perfume with aquatic notes, bergamot, citrus, cinnamon, apple, ambergris, musk and woody notes.', 'OUD X oud perfume' ),
			'body'    => array(
				'intro' => '<p>For many of us, oud means something strong, smoky and best saved for special nights. <strong>OUD X by MR ZAIB</strong> changes that. It is a <strong>long lasting unisex oud perfume</strong> that starts fresh, turns warm and ends deep and woody, so you can wear oud any day you like.</p>',
				'notes' => array( 'Aquatic Notes, Bergamot, Citrus', 'Cinnamon, Apple', 'Ambergris, Musk, Woody Notes' ),
				'story' => '<h2>What OUD X Smells Like</h2><p>The surprise is the opening. Instead of smoke, you get a clean splash of <strong>aquatic notes</strong>, zesty <strong>bergamot</strong> and bright <strong>citrus</strong>. It feels modern and energetic.</p><p>The heart adds warmth and a little sweetness: <strong>cinnamon</strong> and crisp <strong>apple</strong> blend into a cosy, spiced accord that bridges the fresh top and the deep base.</p><p>Then the oud character arrives. Rich <strong>woody notes</strong>, smooth <strong>musk</strong> and salty-warm <strong>ambergris</strong> create a luxurious, lasting trail. It is the depth of oud with the wearability of a fresh fragrance.</p>',
				'wear'  => '<h2>When to Wear OUD X</h2><ul><li><strong>Everyday oud lovers:</strong> fresh enough for daytime, deep enough for night.</li><li><strong>Evenings and dinners:</strong> the woody base feels rich and elegant.</li><li><strong>Weddings and Eid:</strong> a modern oud that suits traditional occasions.</li><li><strong>Men and women:</strong> fully unisex, easy to share.</li></ul>',
				'tip'   => '<strong>Let it settle before judging.</strong> The fresh opening fades into the woody oud base after about 20 minutes, so give it time on skin.',
				'faq'   => array(
					'Is OUD X a heavy oud?' => 'No. OUD X is a fresh woody oud: it opens with aquatic and citrus notes before settling into warm woods, musk and ambergris.',
					'Is OUD X for men or women?' => 'Both. OUD X is a unisex perfume that suits men and women equally.',
					'Can I wear OUD X in summer?' => 'Yes. Its aquatic, bergamot and citrus opening makes it one of the easiest ouds to wear in warm weather.',
				),
				'end'   => '<h2>The Verdict</h2><p><strong>OUD X</strong> is oud for today: fresh at first, spiced in the middle and richly woody at the end. If you have always wanted to wear oud but found it too heavy, this is the one to try.</p>',
			),
		),
		array(
			'slug'    => 'raaz-spicy-tobacco-perfume-for-men',
			'title'   => 'RAAZ: A Spicy Tobacco Perfume for Men With a Secret to Keep',
			'product' => 'raaz-perfume',
			'name'    => 'RAAZ',
			'image'   => 'blog-raaz.jpg',
			'alt'     => 'RAAZ spicy tobacco perfume for men by MR ZAIB white bottle',
			'excerpt' => 'Red apple and mandarin, a spicy heart of pepper and sage, and a dark, smooth base of tobacco, benzoin, woods and patchouli. RAAZ is the mysterious one in the MR ZAIB family.',
			'tags'    => array( 'RAAZ', 'Perfume for Men', 'Tobacco Perfume', 'Spicy Perfume', 'Evening Perfume' ),
			'seo'     => array( 'RAAZ Spicy Tobacco Perfume for Men | MR ZAIB Blog', 'RAAZ by MR ZAIB is a long lasting spicy tobacco perfume for men with red apple, mandarin, pepper, sage, tobacco, benzoin, woody notes and patchouli.', 'RAAZ perfume for men' ),
			'body'    => array(
				'intro' => '<p><strong>Raaz</strong> means a secret, and this perfume wears its name well. <strong>RAAZ by MR ZAIB</strong> is a <strong>spicy tobacco perfume for men</strong>: smooth, warm, a little mysterious and very hard to forget. In its ivory bottle with a gold cap, it looks clean and calm, but the scent inside has real depth.</p>',
				'notes' => array( 'Red Apple, Mandarin Orange', 'Pepper, Sage', 'Tobacco, Benzoin, Woodsy Notes, Patchouli' ),
				'story' => '<h2>What RAAZ Smells Like</h2><p>RAAZ begins fresh and juicy with crisp <strong>red apple</strong> and sweet <strong>mandarin orange</strong>, a bright first impression that keeps it from feeling heavy.</p><p>The heart turns masculine and aromatic. <strong>Pepper</strong> adds a lively spice, and <strong>sage</strong> brings a herbal, slightly smoky freshness that feels grown-up and refined.</p><p>The base is the secret. Smooth, slightly sweet <strong>tobacco</strong>, balsamic <strong>benzoin</strong>, dry <strong>woody notes</strong> and earthy <strong>patchouli</strong> create a warm, rich trail that lasts for hours and gets better as the evening goes on.</p>',
				'wear'  => '<h2>When to Wear RAAZ</h2><ul><li><strong>Evenings out:</strong> the tobacco and benzoin base is warm and magnetic.</li><li><strong>Autumn and winter:</strong> spice and tobacco bloom beautifully in cool air.</li><li><strong>Formal events:</strong> mature and polished with a blazer or waistcoat.</li><li><strong>Date nights:</strong> close, warm and memorable.</li></ul>',
				'tip'   => '<strong>Spray on the chest under your shirt.</strong> Body heat slowly releases the tobacco base, so the scent keeps unfolding all night.',
				'faq'   => array(
					'Does RAAZ smell like cigarettes?' => 'No. Tobacco in perfume smells like sweet, dried tobacco leaves, honeyed and warm, not like smoke. RAAZ balances it with apple, mandarin and woods.',
					'Is RAAZ good for the office?' => 'It works in cooler months with one or two sprays, but it shines most in the evening and at events.',
					'How long does RAAZ last?' => 'Its tobacco, benzoin, woods and patchouli base is long lasting on moisturised skin and holds even longer on clothes.',
				),
				'end'   => '<h2>The Verdict</h2><p><strong>RAAZ</strong> is for the man who prefers to be remembered rather than announced: fresh at first, spicy at heart and warmly mysterious to the end.</p>',
			),
		),
		array(
			'slug'    => 'velora-rose-leather-unisex-perfume',
			'title'   => 'Velora: A Modern Rose Leather Perfume for Men and Women',
			'product' => 'velora-perfume',
			'name'    => 'Velora',
			'image'   => 'blog-velora.jpg',
			'alt'     => 'Velora rose leather unisex perfume by MR ZAIB blue bottle',
			'excerpt' => 'Green tomato leaf, spice and tuberose open into a deep heart of dried rose and iris, then settle on amber, metallic notes and leather. Velora is rose, reimagined for everyone.',
			'tags'    => array( 'Velora', 'Unisex Perfume', 'Rose Perfume', 'Leather Perfume', 'Evening Perfume' ),
			'seo'     => array( 'Velora Rose Leather Unisex Perfume: Notes & Tips | MR ZAIB Blog', 'Velora by MR ZAIB is a long lasting unisex rose leather perfume with tomato leaf, spices, tuberose, dried rose, iris, amber, metallic notes and leather.', 'Velora perfume' ),
			'body'    => array(
				'intro' => '<p>Rose perfumes are often called "for women only". <strong>Velora by MR ZAIB</strong> proves otherwise. This <strong>long lasting unisex rose leather perfume</strong> wraps a rich bouquet of roses in amber and smooth leather, giving it a bold, modern edge that suits men and women equally. In its royal blue bottle with a gold cap, it looks as striking as it smells.</p>',
				'notes' => array( 'Tomato Leaf, Spices, Tuberose', 'Dried Rose, Rose Petals, Rose, Iris', 'Amber, Metallic Notes, Leather' ),
				'story' => '<h2>What Velora Smells Like</h2><p>The opening is unexpected in the best way. <strong>Tomato leaf</strong> gives a crisp, green, garden-fresh snap, warm <strong>spices</strong> add energy, and creamy <strong>tuberose</strong> softens everything with a white-floral glow.</p><p>Then the roses arrive in layers: fresh <strong>rose petals</strong>, a classic velvety <strong>rose</strong> and a deeper, jammy <strong>dried rose</strong>. Powdery <strong>iris</strong> polishes the heart so it feels refined rather than sweet.</p><p>The dry-down is where Velora becomes unforgettable. Warm <strong>amber</strong>, cool <strong>metallic notes</strong> and supple <strong>leather</strong> turn the rose dark, smooth and confident. It is a trail that lingers on clothes and gets compliments long after you leave the room.</p>',
				'wear'  => '<h2>When to Wear Velora</h2><ul><li><strong>Evenings and dinners:</strong> rose and leather feel elegant and magnetic at night.</li><li><strong>Weddings and functions:</strong> rich enough to stand out in a crowded hall.</li><li><strong>Autumn and winter:</strong> amber and leather bloom beautifully in cool air.</li><li><strong>Couples and gifting:</strong> one bottle both partners can share, and a memorable gift for him or her.</li></ul>',
				'tip'   => '<strong>Spray once on a scarf or collar.</strong> Fabric holds the rose and leather base for hours, so the trail stays with you through a long evening.',
				'faq'   => array(
					'Is Velora for men or women?' => 'Both. Velora is a unisex perfume: the rose and tuberose suit women, and the amber and leather base gives it a bold edge that suits men.',
					'Is Velora a sweet rose perfume?' => 'No. Its green tomato leaf opening, powdery iris and leather base keep the rose dark, smooth and modern rather than sugary.',
					'Is Velora good for weddings?' => 'Yes. Its rich rose heart and long lasting amber and leather base make it a great choice for weddings and evening events.',
				),
				'end'   => '<h2>The Verdict</h2><p><strong>Velora</strong> is rose for people who never liked "pretty" perfumes: green, romantic and wrapped in leather. If you want a signature scent that is elegant and bold at the same time, Velora is the one to try.</p>',
			),
		),
		array(
			'slug'    => 'zauq-aromatic-woody-perfume-for-men',
			'title'   => 'ZAUQ: An Aromatic Woody Perfume for Men of Good Taste',
			'product' => 'zauq-perfume',
			'name'    => 'ZAUQ',
			'image'   => 'blog-zauq.jpg',
			'alt'     => 'ZAUQ aromatic woody perfume for men by MR ZAIB frosted bottle',
			'excerpt' => 'Citrus, herbs and amber up top, a herbal, musky and woody heart, and a warm base that is spicy, bitter and balsamic. ZAUQ is the refined everyday signature for men.',
			'tags'    => array( 'ZAUQ', 'Perfume for Men', 'Aromatic Perfume', 'Woody Perfume', 'Office Perfume' ),
			'seo'     => array( 'ZAUQ Aromatic Woody Perfume for Men: Notes & Tips | MR ZAIB Blog', 'ZAUQ by MR ZAIB is a long lasting aromatic woody perfume for men with citrus, amber, herbs, musk, woods and a warm spicy balsamic base.', 'ZAUQ perfume' ),
			'body'    => array(
				'intro' => '<p><strong>Zauq</strong> means taste, the kind of refinement people notice without being told. <strong>ZAUQ by MR ZAIB</strong> bottles that idea into a <strong>long lasting aromatic woody perfume for men</strong>: fresh, clean and quietly confident. In its frosted bottle with a gold cap, it is understated luxury from the first look to the last note.</p>',
				'notes' => array( 'Amber, Aromatic, Citrus', 'Herbal, Musky, Woody', 'Fresh, Spicy, Bitter, Balsamic' ),
				'story' => '<h2>What ZAUQ Smells Like</h2><p>The opening is bright and uplifting. Juicy <strong>citrus</strong> sparkles first, <strong>aromatic</strong> herbs such as lavender and rosemary give it a clean barbershop freshness, and a soft touch of <strong>amber</strong> warms it from underneath.</p><p>The heart is calm and masculine. <strong>Herbal</strong> greens blend with clean <strong>musk</strong> and dry <strong>woods</strong>, the kind of smooth, polished accord that feels right with a crisp shirt or a well-cut kurta.</p><p>In the dry-down ZAUQ shows its depth. A <strong>fresh</strong> lift keeps it wearable, gentle <strong>spice</strong> adds warmth, a refined <strong>bitter</strong> edge keeps it grown-up, and rich <strong>balsamic</strong> resins give it a long lasting, comforting trail.</p>',
				'wear'  => '<h2>When to Wear ZAUQ</h2><ul><li><strong>Office and meetings:</strong> clean, professional and never overpowering.</li><li><strong>Everyday signature:</strong> fresh enough for summer, warm enough for winter.</li><li><strong>Dinners and evenings out:</strong> the balsamic base adds quiet warmth at night.</li><li><strong>Gifting:</strong> a safe, classy gift for a father, brother, husband or friend.</li></ul>',
				'tip'   => '<strong>Refresh the opening at midday.</strong> One spray on the chest after lunch brings back the citrus and herbs while the woody base is still going.',
				'faq'   => array(
					'What does ZAUQ smell like?' => 'ZAUQ is an aromatic woody scent: fresh citrus and herbs with amber at the start, herbal musk and woods in the heart, and a warm spicy, balsamic base.',
					'Is ZAUQ good for the office?' => 'Yes. Its clean aromatic character makes it one of the best MR ZAIB choices for office and daily wear.',
					'Can I wear ZAUQ all year?' => 'Yes. The citrus and herbal notes keep it fresh in summer, and the spicy balsamic base keeps it warm in winter.',
				),
				'end'   => '<h2>The Verdict</h2><p><strong>ZAUQ</strong> is good taste in a bottle: fresh, herbal and woody, with a warm finish that lasts. If you want one refined scent for work, weekends and evenings, ZAUQ is an easy choice.</p>',
			),
		),
		array(
			'slug'    => 'mehfil-fruity-woody-perfume-for-men',
			'title'   => 'Mehfil: The Fruity Woody Perfume That Owns Every Gathering',
			'product' => 'mehfil-perfume',
			'name'    => 'Mehfil',
			'image'   => 'blog-mehfil.jpg',
			'alt'     => 'Mehfil fruity woody perfume for men by MR ZAIB teal bottle',
			'excerpt' => 'Bergamot, apple and pink pepper, a juicy pineapple and jasmine heart, and a smoky base of birch, oak moss and musk. Mehfil is the MR ZAIB scent made for the centre of the room.',
			'tags'    => array( 'Mehfil', 'Perfume for Men', 'Fruity Perfume', 'Woody Perfume', 'Wedding Perfume' ),
			'seo'     => array( 'Mehfil Fruity Woody Perfume for Men: Notes & Tips | MR ZAIB Blog', 'Mehfil by MR ZAIB is a long lasting fruity woody perfume for men with bergamot, apple, pineapple, jasmine, birch, oak moss, musk and ambroxan.', 'Mehfil perfume' ),
			'body'    => array(
				'intro' => '<p>A <strong>mehfil</strong> is where people gather: weddings, dinners, late-night chai with friends. Every mehfil has one person everyone remembers. <strong>Mehfil by MR ZAIB</strong> is made to make that person you. It is a <strong>long lasting fruity woody perfume for men</strong> with a fresh, juicy opening and a smoky, confident trail, bottled in a striking teal and gold bottle.</p>',
				'notes' => array( 'Bergamot, Black Currant, Apple, Lemon, Pink Pepper', 'Pineapple, Patchouli, Moroccan Jasmine', 'Birch, Musk, Oak Moss, Cedarwood, Ambroxan' ),
				'story' => '<h2>What Mehfil Smells Like</h2><p>The first spray is bright and energetic. Zesty <strong>bergamot</strong> and <strong>lemon</strong>, crisp <strong>apple</strong>, tart <strong>black currant</strong> and a tingle of <strong>pink pepper</strong> make it instantly fresh and likeable.</p><p>Then comes the signature heart. Juicy <strong>pineapple</strong> gives Mehfil its famous fruity character, earthy <strong>patchouli</strong> keeps it masculine, and smooth <strong>Moroccan jasmine</strong> adds polish.</p><p>The base is where Mehfil earns its reputation. Smoky <strong>birch</strong>, green <strong>oak moss</strong>, dry <strong>cedarwood</strong>, clean <strong>musk</strong> and warm <strong>ambroxan</strong> create a rich, long lasting trail that feels expensive and gets compliments all evening.</p>',
				'wear'  => '<h2>When to Wear Mehfil</h2><ul><li><strong>Weddings and functions:</strong> fresh enough for a crowded hall, bold enough to be noticed.</li><li><strong>Office and meetings:</strong> two sprays give a confident, clean presence.</li><li><strong>Dinners and date nights:</strong> the smoky birch base feels warm and magnetic.</li><li><strong>All seasons:</strong> fruity and fresh in summer, woody and smoky in winter.</li></ul>',
				'tip'   => '<strong>Two sprays on the neck, one on the chest.</strong> Mehfil projects well, so this is enough for most of the day; add one on clothes for long evenings.',
				'faq'   => array(
					'What does Mehfil smell like?' => 'Mehfil is fruity and woody: fresh bergamot, apple and pink pepper, a pineapple and jasmine heart, and a smoky base of birch, oak moss, musk and ambroxan.',
					'Is Mehfil good for weddings?' => 'Yes. Its fresh opening and confident smoky woody base make it one of the best MR ZAIB choices for weddings and gatherings.',
					'Can I wear Mehfil every day?' => 'Yes. Mehfil is versatile enough for the office, casual days and evenings, all year round.',
				),
				'end'   => '<h2>The Verdict</h2><p><strong>Mehfil</strong> is fresh, fruity and smoky, a scent that makes an entrance and stays in the memory. If you want the perfume people ask about at every gathering, Mehfil is the one.</p>',
			),
		),
		array(
			'slug'    => 'dazor-fresh-fruity-perfume-for-men',
			'title'   => 'Dazor: A Fresh Fruity Woody Perfume for the Modern Man',
			'product' => 'dazor-perfume',
			'name'    => 'Dazor',
			'image'   => 'blog-dazor.jpg',
			'alt'     => 'Dazor fresh fruity woody perfume for men by MR ZAIB clear bottle',
			'excerpt' => 'Crisp apple and citrus, a heart of rose, teak wood and patchouli, and a smooth vanilla musk base. Dazor is the MR ZAIB everyday scent with a magnetic finish.',
			'tags'    => array( 'Dazor', 'Perfume for Men', 'Fresh Perfume for Men', 'Fruity Perfume', 'Everyday Perfume' ),
			'seo'     => array( 'Dazor Fresh Fruity Perfume for Men: Notes & Tips | MR ZAIB Blog', 'Dazor by MR ZAIB is a long lasting fresh fruity woody perfume for men with apple, lemon, bergamot, rose, teak wood, patchouli, vanilla and musk.', 'Dazor perfume' ),
			'body'    => array(
				'intro' => '<p>Some perfumes are only for special nights. <strong>Dazor by MR ZAIB</strong> is the one you reach for every day and still get noticed. It is a <strong>long lasting fresh fruity woody perfume for men</strong>: juicy and bright at first, warm and smooth by evening, in a clean clear glass bottle with a polished silver cap.</p>',
				'notes' => array( 'Apple, Lemon, Bergamot, Orange Blossom', 'Rose, Teak Wood, Patchouli', 'Vanilla, Musk' ),
				'story' => '<h2>What Dazor Smells Like</h2><p>The opening is crisp and mouth-watering. Red <strong>apple</strong> leads, with zesty <strong>lemon</strong> and <strong>bergamot</strong> and a bright lift of <strong>orange blossom</strong>. It feels fresh, clean and full of energy.</p><p>In the heart, a touch of <strong>rose</strong> meets dry <strong>teak wood</strong> and earthy <strong>patchouli</strong>, turning the freshness into something more grown-up and masculine.</p><p>The dry-down is soft and inviting: creamy <strong>vanilla</strong> and clean <strong>musk</strong> stay close to the skin for hours and leave a smooth, attractive trail.</p>',
				'wear'  => '<h2>When to Wear Dazor</h2><ul><li><strong>Office and university:</strong> fresh, clean and never too heavy.</li><li><strong>Casual outings:</strong> the apple and citrus opening feels easy and friendly.</li><li><strong>Dinners and date nights:</strong> the vanilla musk base turns warm and magnetic.</li><li><strong>All seasons:</strong> fresh enough for summer, warm enough for winter.</li></ul>',
				'tip'   => '<strong>Spray on the neck and wrists after a shower.</strong> Warm, clean skin brings out the vanilla musk base and helps Dazor last longer.',
				'faq'   => array(
					'What does Dazor smell like?' => 'Dazor is fresh, fruity and woody: apple, lemon, bergamot and orange blossom on top, rose, teak wood and patchouli in the heart, and vanilla with musk in the base.',
					'Is Dazor good for daily use?' => 'Yes. Dazor is one of the most versatile MR ZAIB perfumes for men, ideal for office, university and everyday wear.',
					'Does Dazor last long?' => 'Yes. Its vanilla and musk base keeps the scent on skin for many hours, and longer on clothes.',
				),
				'end'   => '<h2>The Verdict</h2><p><strong>Dazor</strong> is fresh, confident and easy to love. If you want one perfume that works every day and still turns heads in the evening, Dazor is an easy pick.</p>',
			),
		),
		array(
			'slug'    => 'brave-fresh-fruity-perfume-for-men',
			'title'   => 'Brave: A Fresh, Fearless Perfume for Men Who Stand Out',
			'product' => 'brave-perfume',
			'name'    => 'Brave',
			'image'   => 'blog-brave.jpg',
			'alt'     => 'Brave fresh fruity perfume for men by MR ZAIB smoky black bottle',
			'excerpt' => 'Juicy citrus, guava and peach, a smooth licorice and white-flower heart, and a creamy sandalwood musk base. Brave is the MR ZAIB scent for confident men.',
			'tags'    => array( 'Brave', 'Perfume for Men', 'Fresh Perfume for Men', 'Fruity Perfume', 'Summer Perfume for Men' ),
			'seo'     => array( 'Brave Fresh Fruity Perfume for Men: Notes & Tips | MR ZAIB Blog', 'Brave by MR ZAIB is a long lasting fresh fruity perfume for men with lemon, mandarin, guava, peach, licorice, jasmine, sandalwood, musk and cedar.', 'Brave perfume' ),
			'body'    => array(
				'intro' => '<p>Confidence has a scent. <strong>Brave by MR ZAIB</strong> is a <strong>long lasting fresh fruity perfume for men</strong> made for the days you want to be noticed: juicy and bright when you walk in, smooth and warm long after you leave. It comes in a bold smoky black bottle that looks as fearless as it smells.</p>',
				'notes' => array( 'Lemon, Mandarin Orange, Guava, Peach', 'Licorice, Jasmine, Tuberose, Lily, Aloe Vera', 'Sandalwood, Musk, Cedar' ),
				'story' => '<h2>What Brave Smells Like</h2><p>The first spray is a splash of fruit. Zesty <strong>lemon</strong> and <strong>mandarin orange</strong> meet sweet, tropical <strong>guava</strong> and soft <strong>peach</strong>, fresh and full of energy.</p><p>The heart is where Brave gets its character. A smooth, slightly sweet <strong>licorice</strong> accord sits with <strong>jasmine</strong>, <strong>tuberose</strong> and <strong>lily</strong>, while cool <strong>aloe vera</strong> keeps everything fresh and clean.</p><p>In the dry-down, creamy <strong>sandalwood</strong>, clean <strong>musk</strong> and dry <strong>cedar</strong> give Brave a warm, masculine finish that lasts for hours.</p>',
				'wear'  => '<h2>When to Wear Brave</h2><ul><li><strong>Office and university:</strong> fresh, clean and easy to like.</li><li><strong>Summer days:</strong> the citrus and fruit opening feels cool in the heat.</li><li><strong>Parties and outings:</strong> the sandalwood musk base keeps you noticed all night.</li><li><strong>Gifting:</strong> a crowd-pleasing scent in a striking bottle.</li></ul>',
				'tip'   => '<strong>Spray on the neck and chest, then one on your shirt.</strong> Fabric holds the fresh fruity notes longer, while skin brings out the sandalwood base.',
				'faq'   => array(
					'What does Brave smell like?' => 'Brave is fresh and fruity: lemon, mandarin, guava and peach on top, licorice with white flowers and aloe vera in the heart, and sandalwood, musk and cedar in the base.',
					'Is Brave good for summer?' => 'Yes. Its juicy citrus and fruity opening makes Brave one of the best MR ZAIB perfumes for men in warm weather, and it works all year.',
					'Does Brave last long?' => 'Yes. The sandalwood, musk and cedar base keeps Brave on skin for many hours, and longer on clothes.',
				),
				'end'   => '<h2>The Verdict</h2><p><strong>Brave</strong> is fresh, bold and confident. If you want a fruity perfume for men that feels clean in the day and warm at night, Brave is made for you.</p>',
			),
		),
		array(
			'slug'    => 'baraan-amber-woody-bakhoor-perfume-for-men',
			'title'   => 'Baraan: The Warmth of Bakhoor in a Modern Perfume for Men',
			'product' => 'baraan-perfume',
			'name'    => 'Baraan',
			'image'   => 'blog-baraan.jpg',
			'alt'     => 'Baraan amber woody bakhoor perfume for men by MR ZAIB teal bottle',
			'excerpt' => 'Glowing amber, deep woods and creamy vanilla with a soft floral fruity finish. Baraan brings the smoky warmth of bakhoor to an easy everyday spray.',
			'tags'    => array( 'Baraan', 'Perfume for Men', 'Bakhoor Perfume', 'Amber Perfume', 'Winter Perfume for Men' ),
			'seo'     => array( 'Baraan Amber Woody Bakhoor Perfume for Men | MR ZAIB Blog', 'Baraan by MR ZAIB is a long lasting amber woody bakhoor style perfume for men with amber, woods, vanilla and soft floral fruity notes.', 'Baraan perfume' ),
			'body'    => array(
				'intro' => '<p>In Pakistani homes, the smell of <strong>bakhoor</strong> means something special: Jummah, Eid, guests arriving, a wedding in the family. <strong>Baraan by MR ZAIB</strong> bottles that feeling. It is a <strong>long lasting amber woody perfume for men</strong> with the smoky warmth of bakhoor and a smooth, sweet finish, in a striking teal-to-blue bottle.</p>',
				'notes' => array( 'Amber, Woody Notes', 'Woody Notes, Vanilla', 'Floral Notes, Fruity Notes' ),
				'story' => '<h2>What Baraan Smells Like</h2><p>Baraan opens warm and glowing. Resinous <strong>amber</strong> and dry <strong>woody notes</strong> give it an instant oriental, incense-like richness.</p><p>As it settles, the woods deepen and a creamy <strong>vanilla</strong> softens the smoke, making the scent feel comforting and luxurious rather than heavy.</p><p>In the dry-down, gentle <strong>floral</strong> and ripe <strong>fruity</strong> notes add a soft sweetness that keeps Baraan elegant and easy to wear for hours.</p>',
				'wear'  => '<h2>When to Wear Baraan</h2><ul><li><strong>Jummah and Eid:</strong> the bakhoor warmth feels traditional and festive.</li><li><strong>Weddings and mehndi:</strong> rich, long lasting and noticed in a crowd.</li><li><strong>Winter evenings:</strong> amber and vanilla shine in cool weather.</li><li><strong>Dinners:</strong> two sprays give a warm, refined presence.</li></ul>',
				'tip'   => '<strong>Go light: two or three sprays are enough.</strong> Baraan is rich and projects well; one spray on a shawl or jacket makes the bakhoor trail last all day.',
				'faq'   => array(
					'What does Baraan smell like?' => 'Baraan is warm and oriental: amber and woody notes on top, woods and vanilla in the heart, and soft floral and fruity notes in the base, like modern bakhoor.',
					'Is Baraan good for Eid and weddings?' => 'Yes. Its rich amber, wood and vanilla character makes Baraan a great MR ZAIB choice for Eid, Jummah, weddings and evening events.',
					'Is Baraan a winter perfume?' => 'It shines most in autumn and winter and on cool evenings, but a light application works all year.',
				),
				'end'   => '<h2>The Verdict</h2><p><strong>Baraan</strong> is warm, smoky and smooth, the comfort of bakhoor in a modern perfume. If you love amber, woods and vanilla, Baraan belongs in your collection.</p>',
			),
		),
		array(
			'slug'    => 'tusqan-leather-saffron-perfume-for-men',
			'title'   => 'Tusqan: A Rich Leather and Saffron Perfume for Men',
			'product' => 'tusqan-perfume',
			'name'    => 'Tusqan',
			'image'   => 'blog-tusqan.jpg',
			'alt'     => 'Tusqan leather saffron perfume for men by MR ZAIB inspired by Tuscan Leather',
			'excerpt' => 'Juicy raspberry and saffron, smoky olibanum and a deep base of leather, suede and amber. Tusqan is a bold leather perfume for men, inspired by Tuscan Leather.',
			'tags'    => array( 'Tusqan', 'Perfume for Men', 'Leather Perfume', 'Saffron Perfume', 'Tuscan Leather Inspired' ),
			'seo'     => array( 'Tusqan Leather Saffron Perfume for Men | MR ZAIB Blog', 'Tusqan by MR ZAIB is a long lasting leather perfume for men inspired by Tuscan Leather, with raspberry, saffron, olibanum, suede and amber.', 'Tusqan perfume' ),
			'body'    => array(
				'intro' => '<p>Some scents simply say <strong>confidence</strong>. Leather is one of them. <strong>Tusqan by MR ZAIB</strong> is a <strong>long lasting leather perfume for men</strong>, inspired by Tuscan Leather, that wraps polished leather in saffron, raspberry and amber, in a glowing amber glass bottle with a crystal cap.</p>',
				'notes' => array( 'Raspberry, Saffron, Thyme', 'Olibanum, Jasmine', 'Leather, Suede, Woody Notes, Amber' ),
				'story' => '<h2>What Tusqan Smells Like</h2><p>Tusqan opens with a juicy <strong>raspberry</strong> that is instantly warmed by precious <strong>saffron</strong>, with a fresh herbal edge of <strong>thyme</strong>.</p><p>In the heart, smoky <strong>olibanum</strong> (frankincense) and smooth <strong>jasmine</strong> add an elegant, oriental depth.</p><p>The dry-down is where Tusqan shines: rich <strong>leather</strong>, soft <strong>suede</strong>, dry <strong>woods</strong> and glowing <strong>amber</strong> that stay on skin and clothes for hours.</p>',
				'wear'  => '<h2>When to Wear Tusqan</h2><ul><li><strong>Weddings and baraat:</strong> rich, bold and noticed in a crowd.</li><li><strong>Dinners and parties:</strong> seductive leather and saffron for the evening.</li><li><strong>Winter days:</strong> leather and amber feel perfect in cool weather.</li><li><strong>Important meetings:</strong> one or two sprays give a confident, polished presence.</li></ul>',
				'tip'   => '<strong>Less is more: two or three sprays are enough.</strong> Tusqan is rich and projects well; a spray on a jacket or shawl keeps the leather trail all day.',
				'faq'   => array(
					'What does Tusqan smell like?' => 'Tusqan is a rich leather scent: raspberry, saffron and thyme on top, olibanum and jasmine in the heart, and leather, suede, woods and amber in the base.',
					'Is Tusqan inspired by Tuscan Leather?' => 'Yes. Tusqan by MR ZAIB is inspired by Tuscan Leather, with the same bold saffron, raspberry and leather character at an affordable price in Pakistan.',
					'Is Tusqan a winter perfume?' => 'It shines most in autumn, winter and on evenings, but a light application works all year round.',
				),
				'end'   => '<h2>The Verdict</h2><p><strong>Tusqan</strong> is bold, rich and seductive, a true leather perfume for men. If you love saffron, leather and amber, Tusqan belongs in your collection.</p>',
			),
		),
		array(
			'slug'    => 'obsession-sweet-vanilla-amber-unisex-perfume',
			'title'   => 'Obsession: A Sweet Vanilla Amber Perfume for Him and Her',
			'product' => 'obsession-perfume',
			'name'    => 'Obsession',
			'image'   => 'blog-obsession.jpg',
			'alt'     => 'Obsession sweet vanilla amber unisex perfume by MR ZAIB inspired by Forbidden Craving',
			'excerpt' => 'Zesty blood orange, juicy apple, peach and rose, and a creamy base of vanilla and amber. Obsession is a sweet, addictive unisex perfume inspired by Forbidden Craving.',
			'tags'    => array( 'Obsession', 'Unisex Perfume', 'Vanilla Perfume', 'Sweet Perfume', 'Forbidden Craving Inspired' ),
			'seo'     => array( 'Obsession Sweet Vanilla Amber Unisex Perfume | MR ZAIB Blog', 'Obsession by MR ZAIB is a long lasting sweet unisex perfume inspired by Forbidden Craving, with blood orange, apple, peach, rose, vanilla and amber.', 'Obsession perfume' ),
			'body'    => array(
				'intro' => '<p>Some perfumes you like. Others you cannot stop wearing. <strong>Obsession by MR ZAIB</strong> is the second kind: a <strong>long lasting sweet unisex perfume</strong>, inspired by Forbidden Craving, with juicy fruit, romantic rose and a creamy vanilla amber base, in a clean clear bottle with a black cap.</p>',
				'notes' => array( 'Blood Orange, Bergamot, Cardamom', 'Red Apple, Peach, Margarita, Rose', 'Vanilla Absolute, Amber, Cedarwood, Musk, Benzoin, Sandalwood' ),
				'story' => '<h2>What Obsession Smells Like</h2><p>Obsession opens bright and zesty with <strong>blood orange</strong> and <strong>bergamot</strong>, softened by a warm hint of <strong>cardamom</strong>.</p><p>The heart turns juicy and playful: crisp <strong>red apple</strong>, ripe <strong>peach</strong> and a fun <strong>margarita</strong> accord around a romantic <strong>rose</strong>.</p><p>In the dry-down, <strong>vanilla absolute</strong>, <strong>amber</strong>, <strong>benzoin</strong>, <strong>musk</strong>, <strong>cedarwood</strong> and <strong>sandalwood</strong> melt into a creamy, addictive trail that lasts for hours.</p>',
				'wear'  => '<h2>When to Wear Obsession</h2><ul><li><strong>Date nights:</strong> sweet, warm and close to the skin in the best way.</li><li><strong>Parties and weddings:</strong> fruity and vanilla notes that get noticed.</li><li><strong>Winter evenings:</strong> vanilla and amber feel cosy in cool weather.</li><li><strong>Everyday wear:</strong> one or two sprays for a light, pleasant aura.</li></ul>',
				'tip'   => '<strong>Share it.</strong> Obsession is unisex, so it works for him and her. Spray on pulse points and a little on hair or a scarf for a sweet trail all day.',
				'faq'   => array(
					'What does Obsession smell like?' => 'Obsession is sweet and fruity: blood orange, bergamot and cardamom on top, apple, peach, margarita and rose in the heart, and vanilla, amber, musk and woods in the base.',
					'Is Obsession inspired by Forbidden Craving?' => 'Yes. Obsession by MR ZAIB is inspired by Forbidden Craving, with the same sweet, addictive vanilla amber feel at an affordable price in Pakistan.',
					'Is Obsession for men or women?' => 'Obsession is a unisex perfume, made to suit both men and women.',
				),
				'end'   => '<h2>The Verdict</h2><p><strong>Obsession</strong> is sweet, juicy and seductive, a unisex scent that is hard to forget. If you love fruity notes and creamy vanilla, Obsession belongs in your collection.</p>',
			),
		),
		array(
			'slug'    => 'elara-fresh-citrus-woody-unisex-perfume',
			'title'   => 'Elara: A Fresh Citrus Woody Perfume for Him and Her',
			'product' => 'elara-perfume',
			'name'    => 'Elara',
			'image'   => 'blog-elara.jpg',
			'alt'     => 'Elara fresh citrus woody unisex perfume by MR ZAIB inspired by Alpena',
			'excerpt' => 'Sparkling lemon and grapefruit, an aromatic heart of thyme, jasmine and orchid, and a mossy woody base. Elara is a clean, elegant unisex perfume inspired by Alpena.',
			'tags'    => array( 'Elara', 'Unisex Perfume', 'Fresh Perfume', 'Citrus Perfume', 'Alpena Inspired' ),
			'seo'     => array( 'Elara Fresh Citrus Woody Unisex Perfume | MR ZAIB Blog', 'Elara by MR ZAIB is a long lasting fresh unisex perfume inspired by Alpena, with lemon, bergamot, grapefruit, jasmine, oakmoss and sandalwood.', 'Elara perfume' ),
			'body'    => array(
				'intro' => '<p>Looking for one perfume that feels fresh in the morning and still elegant at night? <strong>Elara by MR ZAIB</strong> is a <strong>long lasting fresh unisex perfume</strong>, inspired by Alpena, with sparkling citrus, soft florals and a smooth mossy woody base, in a smoky glass bottle with a wood-effect cap.</p>',
				'notes' => array( 'Lemon, Bergamot, Grapefruit, Rose', 'Thyme, Orange, Jasmine, Orchid', 'Oakmoss, Myrrh, Cedar, Sandalwood, Patchouli, Musk' ),
				'story' => '<h2>What Elara Smells Like</h2><p>Elara opens with a bright burst of <strong>lemon</strong>, <strong>bergamot</strong> and juicy <strong>grapefruit</strong>, softened by a fresh <strong>rose</strong>.</p><p>The heart is aromatic and graceful: herbal <strong>thyme</strong> and sweet <strong>orange</strong> meet white <strong>jasmine</strong> and exotic <strong>orchid</strong>.</p><p>In the dry-down, <strong>oakmoss</strong>, <strong>myrrh</strong>, <strong>cedar</strong>, <strong>sandalwood</strong>, <strong>patchouli</strong> and <strong>musk</strong> leave a clean, earthy and refined trail.</p>',
				'wear'  => '<h2>When to Wear Elara</h2><ul><li><strong>Office and university:</strong> fresh, clean and never too loud.</li><li><strong>Summer days:</strong> citrus notes feel cool in Pakistani heat.</li><li><strong>Outings and brunch:</strong> light, happy and easy to wear.</li><li><strong>Casual evenings:</strong> the mossy woody base adds quiet elegance.</li></ul>',
				'tip'   => '<strong>Refresh in the afternoon.</strong> Citrus scents shine brightest when fresh; keep Elara handy for one extra spray after lunch on hot days.',
				'faq'   => array(
					'What does Elara smell like?' => 'Elara is fresh and elegant: lemon, bergamot, grapefruit and rose on top, thyme, orange, jasmine and orchid in the heart, and oakmoss, myrrh, cedar, sandalwood, patchouli and musk in the base.',
					'Is Elara inspired by Alpena?' => 'Yes. Elara by MR ZAIB is inspired by Alpena, with a fresh citrus woody character at an affordable price in Pakistan.',
					'Is Elara for men or women?' => 'Elara is a unisex perfume, made to suit both men and women.',
				),
				'end'   => '<h2>The Verdict</h2><p><strong>Elara</strong> is fresh, clean and elegant, an easy everyday scent for him and her. If you love citrus with a refined woody finish, Elara belongs in your collection.</p>',
			),
		),
		array(
			'slug'    => 'aura-fresh-woody-office-perfume-for-men',
			'title'   => 'Aura: The Fresh Woody Office Perfume for Men',
			'product' => 'aura-perfume',
			'name'    => 'Aura',
			'image'   => 'blog-aura.jpg',
			'alt'     => 'Aura fresh woody office perfume for men by MR ZAIB inspired by Office for Men',
			'excerpt' => 'Clean ambroxan and bergamot, a smooth amber woody heart and a soft musky base. Aura is a polished office perfume for men, inspired by Office for Men.',
			'tags'    => array( 'Aura', 'Perfume for Men', 'Office Perfume', 'Fresh Perfume', 'Office for Men Inspired' ),
			'seo'     => array( 'Aura Fresh Woody Office Perfume for Men | MR ZAIB Blog', 'Aura by MR ZAIB is a long lasting fresh woody office perfume for men inspired by Office for Men, with ambroxan, bergamot, amber, jasmine and musk.', 'Aura perfume' ),
			'body'    => array(
				'intro' => '<p>Your workday scent should feel clean, confident and never too loud. <strong>Aura by MR ZAIB</strong> is a <strong>long lasting fresh woody perfume for men</strong>, inspired by Office for Men, made to keep you sharp from the first meeting to the drive home, in a sleek black bottle with a gold label.</p>',
				'notes' => array( 'Ambroxan, Bergamot, Orris Root', 'Woody Notes, Floral Notes, Ambergris, Amber, Jasmine', 'Woody Notes, Musk, Patchouli, Cashalox' ),
				'story' => '<h2>What Aura Smells Like</h2><p>Aura opens crisp and radiant with <strong>ambroxan</strong> and fresh <strong>bergamot</strong>, plus a soft powdery touch of <strong>orris root</strong>.</p><p>The heart is smooth and warm: <strong>woody</strong> and <strong>floral notes</strong> blend with <strong>ambergris</strong>, <strong>amber</strong> and a hint of <strong>jasmine</strong>.</p><p>In the dry-down, <strong>woods</strong>, clean <strong>musk</strong>, <strong>patchouli</strong> and cosy <strong>cashalox</strong> leave a soft, skin-like trail that lasts all day.</p>',
				'wear'  => '<h2>When to Wear Aura</h2><ul><li><strong>Office and meetings:</strong> clean, professional and pleasant up close.</li><li><strong>Interviews:</strong> a confident, polished first impression.</li><li><strong>University and daily wear:</strong> fresh enough for every day.</li><li><strong>Casual evenings:</strong> the amber woody base keeps it smart after work.</li></ul>',
				'tip'   => '<strong>Two sprays before work are enough.</strong> Aura is made to stay close and clean; add one spray on the shirt collar for a trail that lasts through the day.',
				'faq'   => array(
					'What does Aura smell like?' => 'Aura is fresh and woody: ambroxan, bergamot and orris root on top, woods, florals, ambergris, amber and jasmine in the heart, and woods, musk, patchouli and cashalox in the base.',
					'Is Aura inspired by Office for Men?' => 'Yes. Aura by MR ZAIB is inspired by Office for Men, with the same clean, professional character at an affordable price in Pakistan.',
					'Is Aura good for the office?' => 'Yes. Aura was made for work: fresh, clean and long lasting without being overpowering.',
				),
				'end'   => '<h2>The Verdict</h2><p><strong>Aura</strong> is clean, polished and confident, the perfect office perfume for men. If you want a fresh woody scent for every workday, Aura belongs in your collection.</p>',
			),
		),
		array(
			'slug'    => 'perfume-tester-box-find-your-signature-scent',
			'title'   => 'MR ZAIB Tester Box: Try 5 Long Lasting Perfumes and Find Your Signature Scent',
			'product' => 'tester-box',
			'name'    => 'MR ZAIB Tester Box',
			'image'   => 'blog-tester-box.jpg',
			'alt'     => 'MR ZAIB perfume tester box with 5 perfume testers Kahn-vahl Arvon Zay-ab Dazor OUD X',
			'excerpt' => 'Five 5ml Eau de Parfum testers in one luxury box: Kahn-vahl, Arvon, Zay-ab, Dazor and OUD X. The easiest way to find your signature MR ZAIB scent before buying a full bottle.',
			'tags'    => array( 'Tester Box', 'Perfume Tester Box', 'Perfume Sample Set', 'Perfume Gift Set', 'Perfume Testers' ),
			'seo'     => array( 'Perfume Tester Box: Try 5 MR ZAIB Perfumes | MR ZAIB Blog', 'The MR ZAIB Perfume Tester Box has 5 long lasting perfume testers (5ml each): Kahn-vahl, Arvon, Zay-ab, Dazor and OUD X. How to test and choose your signature scent.', 'perfume tester box' ),
			'body'    => array(
				'intro' => '<p>Buying perfume online is exciting, but choosing just one scent without smelling it can be hard. That is why we made the <strong>MR ZAIB Perfume Tester Box</strong>: <strong>five 5ml Eau de Parfum testers</strong> in a luxury black gift box, so you can wear each fragrance on your own skin and find the one that truly feels like you.</p>',
				'notes' => array(),
				'story' => '<h2>What Is Inside the Tester Box</h2><ul><li><strong>Kahn-vahl:</strong> a fresh aquatic <strong>unisex perfume</strong> of coconut water, jasmine and iris over vanilla, sandalwood and amber.</li><li><strong>Arvon:</strong> a bold <strong>perfume for men</strong> of pineapple and spice, Moroccan rose and jasmine, on cacao, vanilla and amber.</li><li><strong>Zay-ab:</strong> a royal oriental <strong>perfume for women</strong> of rose, frankincense, labdanum, white musk and ambergris.</li><li><strong>Dazor:</strong> a fresh fruity <strong>perfume for men</strong> of apple, lemon and bergamot, rose and teak wood, with a vanilla musk finish.</li><li><strong>OUD X:</strong> a modern, fresh <strong>oud perfume</strong> for men and women, with bergamot, cinnamon and apple over ambergris, musk and woods.</li></ul><p>Each tester holds the same high concentration perfume oil as our 50ml bottles, so the performance you feel is the real thing.</p>',
				'wear'  => '<h2>How to Test Perfume the Right Way</h2><ul><li><strong>One scent per day:</strong> your nose gets tired after two or three fragrances.</li><li><strong>Test on skin, not paper:</strong> spray once on the wrist or neck and do not rub.</li><li><strong>Wait for the dry-down:</strong> smell it again after 30 minutes and after 4 hours; the base notes tell you how it really lasts.</li><li><strong>Ask a friend:</strong> others notice your trail better than you do.</li></ul><h2>Who Is the Tester Box For?</h2><ul><li><strong>First-time buyers</strong> who want to try MR ZAIB before a full bottle.</li><li><strong>Gifting:</strong> a ready-made perfume gift set for him, for her or for couples.</li><li><strong>Travellers and office-goers:</strong> pocket-size 5ml sprays for touch-ups.</li></ul>',
				'tip'   => '<strong>Keep a small note of each day\'s scent.</strong> Write how long it lasted and how many compliments it got. By day five, your signature scent chooses itself.',
				'faq'   => array(
					'How many perfumes are in the MR ZAIB Tester Box?' => 'Five testers of 5ml each: Kahn-vahl, Arvon, Zay-ab, Dazor and OUD X.',
					'Are the testers long lasting?' => 'Yes. They are Eau de Parfum with the same oil concentration as our 50ml bottles.',
					'Is the Tester Box a good gift?' => 'Yes. It comes in a luxury black magnetic box with the gold MR ZAIB logo, perfect for birthdays, Eid and weddings.',
					'What is the price of the Tester Box?' => 'Rs. 2,000 with Cash on Delivery all over Pakistan.',
				),
				'end'   => '<h2>The Verdict</h2><p>The <strong>MR ZAIB Tester Box</strong> is the smartest way to start your fragrance journey: five long lasting perfumes, one luxury box, and plenty of sprays to find the scent that will <em>leave your presence</em>.</p>',
			),
		),
	);
}

/** Full HTML of one article. */
function mrzaib_blog_content( $d ) {
	$b = $d['body'];
	return $b['intro']
		. ( empty( $b['notes'] ) ? '' : '<h2>The Fragrance Notes of ' . $d['name'] . '</h2>' . mrzaib_blog_notes_html( $b['notes'][0], $b['notes'][1], $b['notes'][2] ) )
		. $b['story']
		. $b['wear']
		. mrzaib_blog_tips_html( $d['name'], $b['tip'] )
		. mrzaib_blog_faq_html( $b['faq'] )
		. $b['end']
		. mrzaib_blog_cta_html( $d['product'], $d['name'] );
}

/** Icegram's "new post" email would fire once per article: keep it quiet while the theme adds them. */
function mrzaib_blog_mute_newsletter() {
	global $wp_filter;
	if ( empty( $wp_filter['transition_post_status'] ) ) {
		return;
	}
	foreach ( $wp_filter['transition_post_status']->callbacks as $prio => $cbs ) {
		foreach ( $cbs as $cb ) {
			$f = $cb['function'];
			if ( is_array( $f ) && is_object( $f[0] ) && 0 === strpos( get_class( $f[0] ), 'ES_' ) ) {
				remove_action( 'transition_post_status', $f, $prio );
			}
		}
	}
}

/** The "Blog" page used as the posts page (only when none is set). */
function mrzaib_blog_page() {
	$id = (int) get_option( 'page_for_posts' );
	if ( $id && get_post( $id ) ) {
		return $id;
	}
	$p  = get_page_by_path( 'blog' );
	$id = $p ? $p->ID : wp_insert_post( array( 'post_type' => 'page', 'post_title' => 'Blog', 'post_name' => 'blog', 'post_status' => 'publish' ) );
	if ( $id && ! is_wp_error( $id ) && 'page' === get_option( 'show_on_front' ) ) {
		update_option( 'page_for_posts', $id );
		update_post_meta( $id, '_yoast_wpseo_title', 'Perfume Blog: Fragrance Notes, Tips & Guides | MR ZAIB' );
		update_post_meta( $id, '_yoast_wpseo_metadesc', 'The MR ZAIB perfume blog: fragrance notes, how to wear each scent, tips to make perfume last longer and gift ideas for men and women in Pakistan.' );
	}
	return (int) $id;
}

/** True when the post's content is exactly WordPress's default first-post text (block or classic form). */
function mrzaib_is_default_hello_world( $post ) {
	$norm = function ( $t ) {
		return trim( preg_replace( '/\s+/', ' ', (string) $t ) );
	};
	$texts = array_unique( array( 'Welcome to WordPress. This is your first post. Edit or delete it, then start writing!', __( 'Welcome to WordPress. This is your first post. Edit or delete it, then start writing!' ) ) ); // phpcs:ignore
	foreach ( $texts as $t ) {
		foreach ( array( $t, '<!-- wp:paragraph --> <p>' . $t . '</p> <!-- /wp:paragraph -->' ) as $default ) {
			if ( $norm( $post->post_content ) === $norm( $default ) ) {
				return true;
			}
		}
	}
	return false;
}

/** Add or update the articles. $only = article slug, or '' for all. */
function mrzaib_install_blogs( $only = '', $missing_only = false ) {
	$GLOBALS['mrzaib_blog_failed'] = array();
	mrzaib_blog_mute_newsletter();
	$cat = term_exists( 'Perfume Guide', 'category' );
	if ( ! $cat ) {
		$cat = wp_insert_term( 'Perfume Guide', 'category', array( 'slug' => 'perfume-guide', 'description' => 'Fragrance notes, wearing tips and guides for every MR ZAIB perfume.' ) );
	}
	$cat_id = is_array( $cat ) ? (int) $cat['term_id'] : 0;
	mrzaib_blog_page();
	/* WordPress's sample "Hello world!" post, only if its content is still exactly WordPress's default. */
	$hw = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hw && mrzaib_is_default_hello_world( $hw ) && current_user_can( 'delete_post', $hw->ID ) ) {
		wp_trash_post( $hw->ID );
	}
	$n     = 0;
	$posts = mrzaib_blog_posts();
	$count = count( $posts );
	foreach ( $posts as $i => $d ) {
		if ( $only && $only !== $d['slug'] ) {
			continue;
		}
		$ex  = mrzaib_find_blog( $d['slug'] );
		if ( $missing_only && $ex ) {
			continue; // Auto-run never overwrites an article that already exists (or was deleted to trash).
		}
		$arr = array(
			'post_type'      => 'post',
			'post_title'     => $d['title'],
			'post_name'      => $d['slug'],
			'post_content'   => mrzaib_blog_content( $d ),
			'post_excerpt'   => $d['excerpt'],
			'post_status'    => 'publish',
			'comment_status' => 'closed',
			'post_category'  => $cat_id ? array( $cat_id ) : array(),
		);
		if ( $ex && ! current_user_can( 'edit_post', $ex->ID ) ) {
			continue; // Never replace an article the current user may not edit.
		}
		if ( $ex ) {
			$arr['ID'] = $ex->ID;
			if ( 'trash' === $ex->post_status ) {
				wp_untrash_post( $ex->ID );
			}
		} else {
			// Newest product first on the blog page, a few hours apart.
			$arr['post_date'] = gmdate( 'Y-m-d H:i:s', current_time( 'timestamp' ) - ( $count - $i ) * 3 * HOUR_IN_SECONDS ); // phpcs:ignore
		}
		$id = $ex ? wp_update_post( wp_slash( $arr ) ) : wp_insert_post( wp_slash( $arr ) );
		if ( ! $id || is_wp_error( $id ) ) {
			$GLOBALS['mrzaib_blog_failed'][] = $d['slug']; // Read by the automatic run before it records completion.
			continue;
		}
		wp_set_post_tags( $id, array_merge( $d['tags'], array( 'MR ZAIB' ) ), false );
		update_post_meta( $id, '_mrzaib_blog_product', $d['product'] );
		if ( function_exists( 'mrzaib_import_image' ) ) {
			$aid = mrzaib_import_image( $d['image'] );
			if ( $aid ) {
				update_post_meta( $aid, '_wp_attachment_image_alt', $d['alt'] );
				set_post_thumbnail( $id, $aid );
			}
		}
		update_post_meta( $id, '_yoast_wpseo_title', $d['seo'][0] );
		update_post_meta( $id, '_yoast_wpseo_metadesc', $d['seo'][1] );
		update_post_meta( $id, '_yoast_wpseo_focuskw', $d['seo'][2] );
		$n++;
	}
	return sprintf( '%d blog article(s) added or updated.', $n );
}

/** Once after the theme update: add the articles. */
add_action( 'admin_init', function () {
	if ( ! mrzaib_data_ready() ) {
		return;
	}
	if ( (int) get_option( 'mrzaib_blog_v' ) >= MRZAIB_BLOG_V || ! current_user_can( 'publish_posts' ) || wp_doing_ajax() ) {
		return;
	}
	@set_time_limit( 300 ); // phpcs:ignore
	mrzaib_install_blogs( '', true );
	if ( ! empty( $GLOBALS['mrzaib_blog_failed'] ) ) {
		return; // An article could not be added: not recorded, retried on a later visit.
	}
	update_option( 'mrzaib_blog_v', MRZAIB_BLOG_V, false );
} );

/** Posts > MR ZAIB Blogs: add or restore any article. */
add_action( 'admin_menu', function () {
	add_submenu_page( 'edit.php', 'MR ZAIB Blogs', 'MR ZAIB Blogs', 'manage_options', 'mrzaib-blogs', 'mrzaib_blogs_page' );
} );

function mrzaib_blogs_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to manage these articles.', 'mrzaib' ) );
	}
	$msg = '';
	if ( isset( $_POST['mrzaib_add_blog'] ) && check_admin_referer( 'mrzaib_add_blog' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore
		$slug = sanitize_title( wp_unslash( $_POST['mrzaib_add_blog'] ) );
		$msg  = mrzaib_install_blogs( 'all' === $slug ? '' : $slug );
	}
	echo '<div class="wrap"><h1>MR ZAIB Blogs</h1><p style="max-width:760px;font-size:14px">One article for every MR ZAIB perfume, with cover image, fragrance notes, FAQs, tags and Yoast SEO. Click <strong>Add</strong> to bring back a deleted article. Running again updates the article (your own edits to it are replaced).</p>';
	if ( $msg ) {
		echo '<div class="notice notice-success"><p>' . esc_html( $msg ) . '</p></div>';
	}
	echo '<form method="post">';
	wp_nonce_field( 'mrzaib_add_blog' );
	echo '<table class="widefat striped" style="max-width:960px"><thead><tr><th style="width:120px">Cover</th><th>Article</th><th>Status</th><th></th></tr></thead><tbody>';
	foreach ( mrzaib_blog_posts() as $d ) {
		$p      = mrzaib_find_blog( $d['slug'] );
		$status = $p ? $p->post_status : '';
		echo '<tr><td><img src="' . esc_url( get_template_directory_uri() . '/assets/images/' . $d['image'] ) . '" width="110" height="69" style="object-fit:cover;border-radius:6px"></td>';
		echo '<td><strong>' . esc_html( $d['title'] ) . '</strong></td>';
		echo '<td>' . ( $p && 'trash' !== $status ? '&#10004; ' . esc_html( ucfirst( $status ) ) . ' &middot; <a href="' . esc_url( get_permalink( $p ) ) . '" target="_blank">View</a>' : ( 'trash' === $status ? '&#128465; In trash' : '&#10008; Not added' ) ) . '</td>';
		echo '<td><button class="button button-primary" name="mrzaib_add_blog" value="' . esc_attr( $d['slug'] ) . '">' . ( $p && 'trash' !== $status ? 'Update' : 'Add' ) . '</button></td></tr>';
	}
	echo '</tbody></table><p><button class="button" name="mrzaib_add_blog" value="all">Add / update all</button></p></form></div>';
}

/** An article by slug, including one in the trash. */
function mrzaib_find_blog( $slug ) {
	$p = get_page_by_path( $slug, OBJECT, 'post' );
	if ( ! $p ) {
		$q = get_posts( array( 'post_type' => 'post', 'name' => $slug . '__trashed', 'post_status' => 'trash', 'numberposts' => 1 ) );
		$p = $q ? $q[0] : null;
	}
	return $p;
}

/* ---------- Template helpers ---------- */

function mrzaib_read_time( $post = null ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post ) ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/** The product an article is about (WC product or null). */
function mrzaib_blog_product( $post_id ) {
	$slug = get_post_meta( $post_id, '_mrzaib_blog_product', true );
	if ( ! $slug || ! function_exists( 'wc_get_product' ) ) {
		return null;
	}
	$p = get_page_by_path( $slug, OBJECT, 'product' );
	if ( ! $p || 'publish' !== $p->post_status ) {
		return null;
	}
	return wc_get_product( $p->ID );
}

/** FAQ schema for the articles' FAQ blocks. */
add_action( 'wp_footer', function () {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	foreach ( mrzaib_blog_posts() as $d ) {
		if ( $d['slug'] !== $slug ) {
			continue;
		}
		$q = array();
		foreach ( $d['body']['faq'] as $k => $v ) {
			$q[] = array( '@type' => 'Question', 'name' => $k, 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $v ) );
		}
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $q ) ) . "</script>\n";
	}
} );
