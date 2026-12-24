<?php
/**
 * Texts and values of the demo, in the form the abilities take. Elmward Architects, its people and its buildings are invented.
 *
 * "style" is the color of a section, "anchor" the end of its address. "@name" is a picture in demo/images/.
 *
 * @package shaderbit-dev
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$block = static fn( string $name, array $values, string $style = '', array $inner = array(), string $anchor = '' ): array => array_filter(
	array(
		'name'   => "uwp-shaderbit/$name",
		'values' => $values,
		'style'  => $style,
		'inner'  => $inner,
		'anchor' => $anchor,
	)
);
$text  = static fn( string $content ): array => array(
	'name'   => 'core/paragraph',
	'values' => array( 'content' => $content ),
);
$head  = static fn( string $content ): array => array(
	'name'   => 'core/heading',
	'values' => array(
		'content' => $content,
		'level'   => 2,
	),
);
$to    = static fn( string $title, string $path ): array => array(
	'url'   => home_url( $path ),
	'title' => $title,
);

$url = static fn( string $path ): array => array( 'url' => home_url( $path ) );

$people = array(
	array(
		'name'  => 'Mara Lindt',
		'role'  => 'Founder, architect',
		'text'  => 'Draws the first sketch on the plot, not at the desk.',
		'photo' => '@person-mara',
	),
	array(
		'name'  => 'Jonas Weber',
		'role'  => 'Architect, public buildings',
		'text'  => 'Knows every rule for escape routes and how to make them pleasant.',
		'photo' => '@person-jonas',
	),
	array(
		'name'  => 'Aylin Demir',
		'role'  => 'Architect, conversions',
		'text'  => 'Knocks on every wall before she decides which one may go.',
		'photo' => '@person-aylin',
	),
	array(
		'name'  => 'Daniel Osei',
		'role'  => 'Site manager',
		'text'  => 'Is on site at seven and answers the phone until six.',
		'photo' => '@person-daniel',
	),
	array(
		'name'  => 'Lena Brandt',
		'role'  => 'Interior architect',
		'text'  => 'Plans kitchens around the person who cooks in them.',
		'photo' => '@person-lena',
	),
	array(
		'name'  => 'Paul Reiter',
		'role'  => 'Model maker',
		'text'  => 'Builds every house in wood once before it is built in brick.',
		'photo' => '@person-paul',
	),
);
$team   = static fn( string $title ): array => $block( 'team', array( 'title' => $title ), '', array_map( static fn( array $values ): array => $block( 'person', $values ), $people ), 'people' );

$services = array(
	array(
		'title'    => 'New buildings',
		'text'     => 'From the plot to the finished house, with one contact for permits, costs and the building site.',
		'includes' => "Sketch and model\nPermits and engineers\nCost plan for every stage\nVisits on site each week",
		'image'    => '@balconies',
		'link'     => home_url( '/work/service/new-buildings/' ),
	),
	array(
		'title'    => 'Conversions',
		'text'     => 'We keep what still works and open up what stands in the way.',
		'includes' => "Survey of the building\nTalks with the heritage office\nRooms and light\nWork while the house is in use",
		'image'    => '@stairwell',
		'link'     => home_url( '/work/service/conversions/' ),
	),
	array(
		'title'    => 'Interiors',
		'text'     => 'Stairs, built-in shelves and light, drawn for the people who use them every day.',
		'includes' => "Kitchens and stairs\nBuilt-in furniture\nLight and color\nJoiners we know",
		'image'    => '@white-room',
		'link'     => home_url( '/work/service/interiors/' ),
	),
	array(
		'title'    => 'Studies',
		'text'     => 'Find out what your plot allows before you buy it.',
		'includes' => "Building law in plain words\nSize and position\nRough costs\nTwo weeks, fixed price",
		'image'    => '@paper-model',
		'link'     => home_url( '/contact/' ),
	),
);

// Every project page: text beside a picture, then two numbers or a quote.
$project = static fn( array $statement, array $quote = array() ): array => array_values(
	array_filter(
		array(
			$block(
				'statement',
				$statement + array(
					'layout' => 'side',
					'link'   => array(
						'url'   => home_url( '/work/' ),
						'title' => 'See all projects',
					),
				)
			),
			$quote ? $block( 'quote', $quote, 'light' ) : null,
		)
	)
);

return array(
	'details'     => array(
		'claim'           => 'Drawn in Berlin, built to be repaired.',
		'email'           => 'hello@elmward.example',
		'phone'           => '+49 30 5550 0148',
		'address'         => "Bridge Street 12\n10119 Berlin",
		'inquiry_by'      => 'email',
		'inquiry_subject' => 'New project',
		'inquiry_label'   => 'Start a project',
		'open_days'       => array( '1', '2', '3', '4', '5' ),
		'opens'           => '09:00:00',
		'closes'          => '17:00:00',
		'instagram'       => 'https://www.instagram.com/',
		'linkedin'        => 'https://www.linkedin.com/',
		'github'          => null,
		'behance'         => null,
	),
	'images'      => array(
		'curved-stair'    => 'Curved wooden stair that winds up between wooden walls',
		'reading-floors'  => 'Library with open floors behind curved wooden walls',
		'library-roof'    => 'Wide wooden stair in a library below a large skylight',
		'library-visitor' => 'Visitor on a stair between curved wooden walls',
		'library-bands'   => 'Wooden bands of several floors below a glass roof',
		'stair-ring'      => 'Round opening in the ceiling with a wooden stair in the middle',
		'stair-steps'     => 'Curved steps with a line of light along the wall',
		'stair-light'     => 'Handrail with warm light in front of dark wood',
		'stair-column'    => 'Wooden ceiling that flows down into a column beside a window',
		'stair-fold'      => 'Wooden walls of a stair that turn around each other',
		'wooden-spiral'   => 'Wooden spiral staircase seen from below',
		'slatted-stair'   => 'Wide pale stair beside a screen of vertical slats',
		'attic'           => 'White attic with a long wooden shelf and two wooden cupboards',
		'skylight'        => 'Room with pale boards where the sun falls through a skylight',
		'lattice'         => 'Building with a lattice of crossed wooden beams in front of red walls',
		'curved-wood'     => 'Curved wall of narrow wooden strips',
		'red-gable'       => 'Red gable with black bay windows',
		'slats'           => 'Building with round corners behind upright wooden slats',
		'hillside'        => 'Timber house on tall columns above a wooded slope in the evening',
		'white-table'     => 'Long white table with six chairs on a wooden floor',
		'balconies'       => 'White building with balconies behind wooden slats',
		'stairwell'       => 'White stairwell with slats below a skylight',
		'white-room'      => 'White room with wooden shelves up to the ceiling',
		'paper-model'     => 'Cardboard model of a low building between small trees',
		'white-front'     => 'White front with a long balcony and wooden slats',
		'stair-model'     => 'Wooden model of a building with open stairs',
		'pen'             => 'Hand with a pen above a large drawing',
		'desk'            => 'Man at a wooden desk with drawings below a lamp',
		'old-timber'      => 'Old wooden boards and beams in warm light',
		'metal'           => 'Curved metal panels of a building against a pale sky',
		'plans'           => 'Floor plan with pens, tape and a black drawing tube',
		'sketching'       => 'Person drawing by hand at a wooden desk',
		'person-mara'     => 'Portrait of Mara Lindt',
		'person-jonas'    => 'Portrait of Jonas Weber',
		'person-aylin'    => 'Portrait of Aylin Demir',
		'person-daniel'   => 'Portrait of Daniel Osei',
		'person-lena'     => 'Portrait of Lena Brandt',
		'person-paul'     => 'Portrait of Paul Reiter',
	),
	'services'    => array(
		'new-buildings' => array( 'New buildings', 'Houses, schools and libraries we have planned from the empty plot to the day the doors open.' ),
		'conversions'   => array( 'Conversions', 'Old houses and attics with a new use. We have kept what still works and opened up what stood in the way.' ),
		'interiors'     => array( 'Interiors', 'Stairs, shelves and light we have drawn for the people who use these rooms every day.' ),
	),

	'menu'        => array(
		'New buildings' => 'From the plot to the finished house',
		'Conversions'   => 'Keep what works, open what does not',
		'Interiors'     => 'Stairs, shelves and light',
		'Studies'       => 'What your plot allows, before you buy',
	),
	'legal'       => array(
		'Imprint'        => 'https://www.unleash-wp.com/en/imprint/',
		'Privacy policy' => 'https://www.unleash-wp.com/en/privacy-policy/',
	),

	'uwp_project' => array(
		'open-rooms-library' => array(
			'title'    => 'Open Rooms Library',
			'excerpt'  => 'A city library with 900 seats, where every floor opens to the next one and daylight reaches the last shelf.',
			'image'    => '@reading-floors',
			'order'    => 1,
			'services' => array( 'new-buildings' ),
			'fields'   => array(
				'uwp_shaderbit_place'  => 'Leipzig',
				'uwp_shaderbit_kind'   => 'library',
				'uwp_shaderbit_client' => 'City of Leipzig',
				'uwp_shaderbit_year'   => '2026',
				'uwp_shaderbit_area'   => 6400,
				'uwp_shaderbit_status' => 'done',
			),
			'gallery'  => array(
				'title'  => 'Inside the library',
				'images' => array( '@library-visitor', '@library-bands' ),
			),
			'blocks'   => $project(
				array(
					'title' => 'Daylight reaches every floor',
					'text'  => "The roof opens above a wide wooden stair, and the light falls down to the entrance. Whoever comes in sees all floors at once and finds the way without a sign.\n\nThe curved walls are clad in wood. They keep the noise of the entrance away from the people who read.",
					'image' => '@library-roof',
				),
				array(
					'quote' => 'People come for a book and stay for the light.',
					'name'  => 'Ruth Calder',
					'role'  => 'Director of the library',
				)
			),
		),
		'stair-house'        => array(
			'title'    => 'Stair House',
			'excerpt'  => 'A house for art gets a wooden stair that leads every visitor through all four floors.',
			'image'    => '@wooden-spiral',
			'order'    => 2,
			'services' => array( 'interiors', 'conversions' ),
			'fields'   => array(
				'uwp_shaderbit_place'  => 'Berlin',
				'uwp_shaderbit_kind'   => 'culture',
				'uwp_shaderbit_client' => 'Art House Association',
				'uwp_shaderbit_year'   => '2025',
				'uwp_shaderbit_area'   => 2100,
				'uwp_shaderbit_status' => 'done',
			),
			'gallery'  => array(
				'title'  => 'The stair from every side',
				'images' => array( '@stair-ring', '@stair-steps', '@stair-light', '@stair-column', '@stair-fold' ),
			),
			'blocks'   => $project(
				array(
					'title' => 'One wooden stair joins four floors',
					'text'  => "Before, four halls lay on top of each other and a lift was the only way between them. Now a stair winds through the middle, wide enough to stop and look around.\n\nThe wood comes from a sawmill forty kilometers away. If a step wears out, it can be replaced without touching the others.",
					'image' => '@slatted-stair',
				)
			),
		),
		'attic-studio'       => array(
			'title'    => 'Attic Studio',
			'excerpt'  => 'The attic of an old warehouse becomes a bright studio for eight people who used to store boxes there.',
			'image'    => '@attic',
			'order'    => 3,
			'services' => array( 'conversions' ),
			'fields'   => array(
				'uwp_shaderbit_place'  => 'Rostock',
				'uwp_shaderbit_kind'   => 'studio',
				'uwp_shaderbit_client' => 'Voss and Daughters, bookbinders',
				'uwp_shaderbit_year'   => '2025',
				'uwp_shaderbit_area'   => 340,
				'uwp_shaderbit_status' => 'done',
			),
			'blocks'   => $project(
				array(
					'title' => 'Daylight from above, storage along the walls',
					'text'  => "The attic had one small window and a roof that let the rain in. We repaired the roof, cut a skylight into it and lined the walls with pale boards.\n\nShelves and cupboards stand along the edges, so the middle stays free for the large tables. The workshop below was open the whole time.",
					'image' => '@skylight',
					'side'  => 'right',
				),
				array(
					'quote' => 'We work up here from morning to evening and switch the lamps on at five.',
					'name'  => 'Henrik Voss',
					'role'  => 'Bookbinder',
				)
			),
		),
		'lattice-school'     => array(
			'title'    => 'Lattice School',
			'excerpt'  => 'A school for 420 children, carried by a frame of crossed wooden beams that everybody can see.',
			'image'    => '@lattice',
			'order'    => 4,
			'services' => array( 'new-buildings' ),
			'fields'   => array(
				'uwp_shaderbit_place'  => 'Pirna',
				'uwp_shaderbit_kind'   => 'school',
				'uwp_shaderbit_client' => 'Town of Pirna',
				'uwp_shaderbit_year'   => '2024',
				'uwp_shaderbit_area'   => 5200,
				'uwp_shaderbit_status' => 'done',
			),
			'blocks'   => $project(
				array(
					'title' => 'The wooden frame carries the building',
					'text'  => "The crossed beams stand in front of the classrooms and carry the roof. That is why there are no columns inside, and the school can move its walls when classes grow.\n\nThe beams were cut in a hall nearby and put up in seven weeks, most of them during the summer holidays.",
					'image' => '@curved-wood',
				)
			),
		),
		'red-yard'           => array(
			'title'    => 'Red Yard',
			'excerpt'  => 'Forty-two flats behind a red gable. The front house is lived in, the houses in the yard follow in 2027.',
			'image'    => '@red-gable',
			'order'    => 5,
			'services' => array( 'new-buildings' ),
			'fields'   => array(
				'uwp_shaderbit_place'  => 'Berlin',
				'uwp_shaderbit_kind'   => 'housing',
				'uwp_shaderbit_client' => 'Housing cooperative Yard 9',
				'uwp_shaderbit_area'   => 3900,
				'uwp_shaderbit_status' => 'site',
				'uwp_shaderbit_opens'  => '2027-09-01',
				'uwp_shaderbit_color'  => 'var:preset|color|accent-1',
			),
			'blocks'   => $project(
				array(
					'title' => 'Bay windows bring light into every flat',
					'text'  => "Each flat has a window that reaches out over the street. You can sit in it, and you see who is coming home.\n\nThe houses in the yard get slats of wood instead of the red front. The cooperative chose both in a vote, and it was a close one.",
					'image' => '@slats',
					'side'  => 'right',
				)
			),
		),
		'larch-house'        => array(
			'title'    => 'Larch House',
			'excerpt'  => 'A timber house stands on columns above a steep slope, so the old trees below it could stay.',
			'image'    => '@hillside',
			'order'    => 6,
			'services' => array( 'new-buildings', 'interiors' ),
			'fields'   => array(
				'uwp_shaderbit_place'  => 'Potsdam',
				'uwp_shaderbit_kind'   => 'home',
				'uwp_shaderbit_client' => 'Two households',
				'uwp_shaderbit_year'   => '2023',
				'uwp_shaderbit_area'   => 280,
				'uwp_shaderbit_status' => 'done',
			),
			'blocks'   => $project(
				array(
					'title' => 'Room for two families at one table',
					'text'  => "Grandparents live on the garden side, parents and children on the side of the view. In between lies one kitchen with a table for everybody.\n\nThe house can be divided or joined later. All walls that may move are marked in the plan.",
					'image' => '@white-table',
				)
			),
		),
	),

	// Pictures with a sign for the photographer.
	'credited'    => array( 'curved-stair', 'white-table', 'metal', 'wooden-spiral', 'stair-ring', 'stair-steps', 'stair-light', 'stair-column', 'stair-fold' ),

	'topics'      => array(
		'Working with us' => 'What happens between the first phone call and the day you get the keys, told by the people who do it.',
		'Conversions'     => 'Old houses, new uses. What we keep, what we open up, and how we find out before anyone starts to build.',
		'Materials'       => 'Wood, brick and lime after five, ten and fifty winters, so you know what you choose.',
	),

	'post'        => array(
		'what-to-bring-to-a-first-meeting' => array(
			'title'   => 'What to bring to a first meeting',
			'excerpt' => 'You need no drawings and no budget to the last euro. Three things help us more.',
			'image'   => '@pen',
			'date'    => '2026-11-18 09:00:00',
			'topic'   => 'Working with us',
			'blocks'  => array(
				$text( 'Many people apologize because they come without a plan. You do not need one. A good first meeting needs an hour and three things you have already.' ),
				$head( 'A photo of the place you like most' ),
				$text( 'It may be a kitchen in an old flat or a bench at a lake. It tells us more about light and size than any list of rooms.' ),
				$head( 'A normal Tuesday' ),
				$text( 'Write down what happens in your home from morning to evening. Who gets up first, where do the wet shoes go, where is it loud? The plan starts there.' ),
				$head( 'The one thing that must stay' ),
				$text( 'A tree, a view, the table of your parents. Tell us early, and we will draw around it.' ),
			),
		),
		'why-old-walls-are-worth-the-work' => array(
			'title'   => 'Why old walls are worth the work',
			'excerpt' => 'Tearing down looks cheaper on paper. We count again, with everything the paper leaves out.',
			'image'   => '@desk',
			'date'    => '2026-10-07 09:00:00',
			'topic'   => 'Conversions',
			'blocks'  => array(
				$text( 'A brick wall from 1900 has paid for itself long ago. It carries, it stores warmth, and nobody has to burn new bricks for it.' ),
				$head( 'What a survey tells you' ),
				$text( 'Before we decide, we measure moisture, open the floor in three places and look at the roof. That takes a week and has saved more than one house.' ),
				$head( 'When we say no' ),
				$text( 'Some walls cannot be saved. Then we say so in the first month, before you have paid for drawings.' ),
			),
		),
		'how-timber-ages'                  => array(
			'title'   => 'How timber ages',
			'excerpt' => 'Larch needs no paint. You only have to like how it looks after five winters.',
			'image'   => '@old-timber',
			'date'    => '2026-09-02 09:00:00',
			'topic'   => 'Materials',
			'blocks'  => array(
				$text( 'New larch is orange. After two years it is brown, after five it is silver, and then it stays that way for decades.' ),
				$head( 'Keep it dry behind the boards' ),
				$text( 'Rain is no problem as long as the wood can dry. We leave a gap of four centimeters behind the boards, open at the top and at the bottom.' ),
				$head( 'Look at an old one first' ),
				$text( 'We take you to a house that is ten years old before you decide. Half of our clients choose larch after that visit, the other half choose brick.' ),
			),
		),
	),

	'page'        => array(
		'start'    => array(
			'title'   => 'Start',
			'excerpt' => 'We plan homes, schools and libraries in Berlin and stay with you from the first sketch to the day you move in.',
			'blocks'  => array(
				$block(
					'hero',
					array(
						'title'       => "Spaces made of\nwood and light",
						'text'        => 'We plan homes, schools and libraries in Berlin and stay with you from the first sketch to the day you move in.',
						'image'       => '@curved-stair',
						'ground'      => 'var:preset|color|accent-3',
						'link_second' => $to( 'See our projects', '/work/' ),
					)
				),
				$block(
					'section-title',
					array(
						'title' => 'What we build',
						'text'  => 'Four kinds of work, one small team. Whichever you choose, the people who draw your house are also the ones on site.',
					)
				),
				$block(
					'boxes',
					array(
						'title_1'      => 'New buildings',
						'text_1'       => 'From the plot to the finished house, with one contact for permits, costs and the building site.',
						'link_1'       => home_url( '/work/service/new-buildings/' ),
						'background_1' => 'var:preset|color|accent-3',
						'image_1'      => '@white-front',
						'icon_2'       => 'uwp-shaderbit/window',
						'title_2'      => 'Conversions',
						'text_2'       => 'We keep what still works and open up what stands in the way.',
						'link_2'       => home_url( '/work/service/conversions/' ),
						'background_2' => 'var:preset|color|accent-1',
						'icon_3'       => 'uwp-shaderbit/stairs',
						'title_3'      => 'Interiors',
						'text_3'       => 'Stairs, built-in shelves and light, drawn for the people who use them every day.',
						'link_3'       => home_url( '/work/service/interiors/' ),
						'icon_4'       => 'uwp-shaderbit/model',
						'title_4'      => 'Studies',
						'text_4'       => 'Find out what your plot allows before you buy it.',
						'link_4'       => home_url( '/services/#studies' ),
						'title_5'      => 'Public buildings',
						'text_5'       => 'Libraries and schools, tested as a wooden model before anyone builds.',
						'link_5'       => home_url( '/work/' ),
						'background_5' => 'var:preset|color|accent-3',
						'image_5'      => '@stair-model',
					)
				),
				$block(
					'project-list',
					array(
						'title'  => 'Recent projects',
						'source' => 'latest',
						'status' => 'done',
						'count'  => 4,
						'link'   => $to( 'All projects', '/work/' ),
					)
				),
				$block(
					'steps',
					array(
						'title'  => 'From the first sketch to the keys',
						'icon_1' => 'uwp-shaderbit/measure',
						'name_1' => 'Measure',
						'text_1' => 'We survey the plot or the old walls ourselves, before anyone draws a line.',
						'icon_2' => 'uwp-shaderbit/draw',
						'name_2' => 'Draw',
						'text_2' => 'You see plans and models you can read, with the cost next to every option.',
						'icon_3' => 'uwp-shaderbit/build',
						'name_3' => 'Build',
						'text_3' => 'One of us is on site every week and answers the phone in between.',
						'icon_4' => 'uwp-shaderbit/hand-over',
						'name_4' => 'Hand over',
						'text_4' => 'You get the keys, all documents and a visit from us after the first winter.',
					)
				),
				$block(
					'plan',
					array(
						'title' => 'We plan around your day',
						'text'  => 'We walk through your day first, then we draw. You see where the morning sun falls and how far the kitchen is from the table before anyone orders a brick.',
						'rooms' => true,
						'route' => true,
					)
				),
				$team( 'The people who plan and build' ),
			),
		),
		'services' => array(
			'title'   => 'Services',
			'excerpt' => 'We take on eight buildings a year and no more. That is how we can stay with every one of them until the keys are handed over.',
			'image'   => '@metal',
			'blocks'  => array(
				$block(
					'section-title',
					array(
						'title' => 'Four ways to work with us',
						'text'  => 'Tell us what you have: a plot, an old house or only a question. We say in the first talk which way fits and what it costs.',
					)
				),
				...array_map( static fn( array $values ): array => $block( 'service', $values, '', array(), sanitize_title( $values['title'] ) ), $services ),
				$block(
					'plan',
					array(
						'title' => 'How your project runs',
						'text'  => "In the first month we measure, listen and draw by hand. Then you get a model in wood and a cost plan, and you decide whether we go on.\n\nPermits take three to six months, and building takes about a year.",
						'route' => true,
					),
					'light'
				),
				$block(
					'questions',
					array(
						'title'      => 'Common questions',
						'question_1' => 'What does an architect cost?',
						'answer_1'   => 'For a house you pay between 10 and 14 percent of the building costs, spread over the whole time. You get the number in writing before we start.',
						'question_2' => 'Can we stay in the house during the work?',
						'answer_2'   => 'Often, yes. We plan the work in stages, so that a kitchen and a bathroom are always usable. We tell you honestly when a hotel is the better idea.',
						'question_3' => 'Do you also build outside Berlin?',
						'answer_3'   => 'Up to about two hours by train. We want to be on site every week, and that is the distance where it still works.',
					)
				),
			),
		),
		'about'    => array(
			'title'   => 'About',
			'excerpt' => 'Elmward is an office of six architects and makers in Berlin. We plan houses that can be repaired, changed and handed on to the next family.',
			'image'   => '@white-table',
			'fields'  => array( 'uwp_shaderbit_focus' => 'bottom' ),
			'blocks'  => array(
				$block(
					'statement',
					array(
						'title'  => 'Buildings that can be repaired',
						'text'   => "Mara founded the office in a former bakery with one drawing table. The table is still there, and all six of us eat lunch at it.\n\nWe plan few buildings, and we visit them again after one, five and ten years. What we learn there goes into the next one.",
						'image'  => '@sketching',
						'layout' => 'side',
						'side'   => 'right',
					)
				),
				$block(
					'quote',
					array(
						'quote' => 'A good house still works when the people in it have changed.',
						'name'  => 'Mara Lindt',
						'role'  => 'Founder',
					),
					'light'
				),
				$team( 'The people' ),
				$block(
					'questions',
					array(
						'title'      => 'About our work',
						'question_1' => 'How many projects do you have at a time?',
						'answer_1'   => 'Never more than eight. Each of us knows every building in the office, so nobody has to start from zero when a colleague is ill.',
						'question_2' => 'Who looks after the building site?',
						'answer_2'   => 'Daniel. He is on site every week, writes down what was agreed and calls you before something becomes expensive.',
						'question_3' => 'Do you also work on listed buildings?',
						'answer_3'   => 'Yes, about a third of our work is in houses older than a hundred years. We talk to the heritage office first.',
						'question_4' => 'Do you build with timber?',
						'answer_4'   => 'Whenever it fits the plot and the fire rules. We have built four timber houses, and you can visit two of them with us.',
						'question_5' => 'Do you take students and trainees?',
						'answer_5'   => 'Every spring we have a place for six months, paid and with a drawing table of your own. Write to Mara before the end of January.',
					)
				),
			),
		),
		'contact'  => array(
			'title'   => 'Contact',
			'excerpt' => 'Write, call or come by between nine and five. There is always coffee, and usually the model of a new house on the table.',
			'blocks'  => array(
				$block(
					'contact',
					array(
						'parts' => array( 'email', 'phone', 'address', 'hours' ),
						'size'  => 'large',
					)
				),
				$block(
					'statement',
					array(
						'title'  => 'How to find us',
						'text'   => "Take the tram to Bridge Street and walk towards the river. The office is in the old bakery with the wide window.\n\nThere is a lift, and room for bicycles in the yard. Bring your plans if you have some, a photo of the place is enough too.",
						'image'  => '@plans',
						'layout' => 'side',
					),
					'light'
				),
			),
		),
		'journal'  => array(
			'title'   => 'Journal',
			'excerpt' => 'What we learn on site and at the drawing table, from the first meeting to the question of how timber ages.',
		),
	),
);
