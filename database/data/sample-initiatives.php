<?php

/*
|--------------------------------------------------------------------------
| Initiative templates (2 per category) with 2 matching photos each
|--------------------------------------------------------------------------
|
| SampleDataSeeder turns each template into real initiatives for the NPOs
| whose "focus" includes that category. {city} is replaced automatically.
| Descriptions are written carefully because they drive the AI matching.
|
| Photos: freely licensed (CC BY / CC BY-SA / CC0 / Public Domain) from
| Flickr, found through Openverse. The seeder downloads each one once and
| shows its credit on the initiative page.
|
*/

return [

    'environment' => [
        [
            'title'        => 'Mangrove Replanting Day',
            'venue'        => 'Mangrove conservation site, {city}',
            'description'  => 'Plant mangrove saplings along the coastline to protect it from erosion and give fish and crabs a safe nursery. Volunteers work in the mud at low tide, guided by our conservation officers.',
            'requirements' => 'Wear old clothes and booties — you will get muddy. Bring a hat, water bottle and sunscreen.',
            'skills'       => ['physical-labour', 'logistics-coordination'],
            'start' => '08:00', 'end' => '12:00', 'capacity' => 40,
            'images' => [
                ['url' => 'https://live.staticflickr.com/65535/52024064610_53d97afa21_b.jpg', 'credit' => 'Green Office Pakistan / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/76719458@N06/52024064610'],
                ['url' => 'https://live.staticflickr.com/65535/52023587928_83d63d23a3_b.jpg', 'credit' => 'Green Office Pakistan / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/76719458@N06/52023587928'],
            ],
        ],
        [
            'title'        => 'River Cleanup and Waste Audit',
            'venue'        => 'Riverside park, {city}',
            'description'  => 'Remove plastic and rubbish from the riverbank, then sort and count it so we can report the main pollution sources to the local council. Great for nature lovers who enjoy outdoor work.',
            'requirements' => 'Closed shoes and long pants. Gloves, grabbers and bags are provided.',
            'skills'       => ['physical-labour', 'administration-data-entry'],
            'start' => '08:00', 'end' => '11:30', 'capacity' => 30,
            'images' => [
                ['url' => 'https://live.staticflickr.com/65535/52425206221_19eab1464f_b.jpg', 'credit' => 'mypubliclands / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/91981596@N06/52425206221'],
                ['url' => 'https://live.staticflickr.com/2891/33068798833_67777ac435_b.jpg', 'credit' => 'USFWS Pacific / Flickr (Public Domain)', 'source' => 'https://www.flickr.com/photos/52133016@N08/33068798833'],
            ],
        ],
    ],

    'education' => [
        [
            'title'        => 'Weekend Reading Buddies for Primary Pupils',
            'venue'        => 'Community learning centre, {city}',
            'description'  => 'Read storybooks one-to-one with children aged 7 to 10 who are behind in reading. A short training session and all reading materials are provided. Patience and a love of books are all you need.',
            'requirements' => 'Commit to at least two sessions. Child-safety briefing required.',
            'skills'       => ['teaching-tutoring', 'translation-languages'],
            'start' => '09:00', 'end' => '11:00', 'capacity' => 15,
            'images' => [
                ['url' => 'https://live.staticflickr.com/7051/6801007238_250d74e628_b.jpg', 'credit' => 'Presidio of Monterey: DLIFLC & USAG / Flickr (Public Domain)', 'source' => 'https://www.flickr.com/photos/38345529@N05/6801007238'],
                ['url' => 'https://live.staticflickr.com/6111/6259998279_c2c30f1c96_b.jpg', 'credit' => 'North Charleston / Flickr (CC BY-SA 2.0)', 'source' => 'https://www.flickr.com/photos/36686551@N06/6259998279'],
            ],
        ],
        [
            'title'        => 'SPM Maths & Science Revision Class',
            'venue'        => 'Public library meeting room, {city}',
            'description'  => 'Help Form 5 students from low-income families revise Mathematics, Physics and Chemistry before their SPM exams through small-group tutoring and past-year questions.',
            'requirements' => 'Good results in SPM Maths/Science or a related degree.',
            'skills'       => ['teaching-tutoring'],
            'start' => '14:00', 'end' => '17:00', 'capacity' => 10,
            'images' => [
                ['url' => 'https://live.staticflickr.com/5460/9605585697_a34b128e25_b.jpg', 'credit' => 'US Department of Education / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/48445211@N06/9605585697'],
                ['url' => 'https://live.staticflickr.com/7303/9608814228_9c9e2f953f_b.jpg', 'credit' => 'US Department of Education / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/48445211@N06/9608814228'],
            ],
        ],
    ],

    'community-care' => [
        [
            'title'        => 'Gotong-Royong Kampung Clean & Repair',
            'venue'        => 'Dewan orang ramai, {city}',
            'description'  => 'Join residents to clean drains, repaint the community hall and repair a playground in a low-income neighbourhood. A friendly day of teamwork with breakfast and lunch provided.',
            'requirements' => 'Wear clothes suitable for painting and outdoor work.',
            'skills'       => ['physical-labour', 'event-management'],
            'start' => '08:00', 'end' => '13:00', 'capacity' => 50,
            'images' => [
                ['url' => 'https://live.staticflickr.com/5188/5577101536_c5b318e16f_b.jpg', 'credit' => 'US Army Africa / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/36281822@N08/5577101536'],
                ['url' => 'https://live.staticflickr.com/4191/34690351001_a1ff2faa51_b.jpg', 'credit' => 'mypubliclands / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/91981596@N06/34690351001'],
            ],
        ],
        [
            'title'        => 'Home Repair for Single Mothers',
            'venue'        => 'Taman perumahan rakyat, {city}',
            'description'  => 'Fix leaking roofs, broken doors, lights and taps in the homes of single mothers who cannot afford repairs. Volunteers with handyman or electrical skills are especially welcome.',
            'requirements' => 'Bring your own basic tools if you have them.',
            'skills'       => ['physical-labour', 'logistics-coordination'],
            'start' => '09:00', 'end' => '16:00', 'capacity' => 12,
            'images' => [
                ['url' => 'https://live.staticflickr.com/8014/7514474682_f5150c284a_b.jpg', 'credit' => 'USDAgov / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/41284017@N08/7514474682'],
                ['url' => 'https://live.staticflickr.com/8010/7514474820_452f363237_b.jpg', 'credit' => 'USDAgov / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/41284017@N08/7514474820'],
            ],
        ],
    ],

    'elderly-care' => [
        [
            'title'        => 'Tea Time & Games with Senior Citizens',
            'venue'        => 'Rumah orang tua, {city}',
            'description'  => 'Spend an afternoon with residents of an old folks\' home: serve tea, play carrom and dam, sing old songs and listen to their stories. Many residents rarely receive visitors.',
            'requirements' => 'Dress modestly. Please stay home if you have flu symptoms.',
            'skills'       => ['social-care-empathy', 'event-management'],
            'start' => '15:00', 'end' => '17:30', 'capacity' => 15,
            'images' => [
                ['url' => 'https://live.staticflickr.com/2680/4398796876_f21cb735a6_b.jpg', 'credit' => 'British Red Cross / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/28884294@N04/4398796876'],
                ['url' => 'https://live.staticflickr.com/3779/11219737634_78f0ffdb8d_b.jpg', 'credit' => 'Pictures by Ann / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/12560758@N07/11219737634'],
            ],
        ],
        [
            'title'        => 'Health Check Helpers for Seniors',
            'venue'        => 'Klinik komuniti, {city}',
            'description'  => 'Assist nurses at a free health screening for senior citizens: registration, guiding elderly visitors between stations and measuring blood pressure under supervision.',
            'requirements' => 'Medical or nursing students preferred, but not required.',
            'skills'       => ['first-aid-medical', 'administration-data-entry', 'social-care-empathy'],
            'start' => '08:30', 'end' => '13:00', 'capacity' => 12,
            'images' => [
                ['url' => 'https://live.staticflickr.com/6151/6253268005_7a6606a9e8_b.jpg', 'credit' => 'Fort George G. Meade / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/64000826@N08/6253268005'],
                ['url' => 'https://live.staticflickr.com/65535/49801326103_0b9af4a38f_b.jpg', 'credit' => 'SC Guard / Flickr (Public Domain)', 'source' => 'https://www.flickr.com/photos/58720666@N05/49801326103'],
            ],
        ],
    ],

    'children-youth' => [
        [
            'title'        => 'Fun Learning Camp for Orphans',
            'venue'        => 'Children\'s home, {city}',
            'description'  => 'Run games, arts and crafts, and teamwork activities for children from an orphanage during a one-day camp. Energetic volunteers who enjoy working with kids will love this.',
            'requirements' => 'Child-safety briefing on the morning of the camp.',
            'skills'       => ['event-management', 'teaching-tutoring'],
            'start' => '09:00', 'end' => '17:00', 'capacity' => 20,
            'images' => [
                ['url' => 'https://live.staticflickr.com/4137/4807238497_40c7259175_b.jpg', 'credit' => 'USAG-Humphreys / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/31687107@N07/4807238497'],
                ['url' => 'https://live.staticflickr.com/7139/7082903443_2e805a5c2f_b.jpg', 'credit' => 'USAG-Humphreys / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/31687107@N07/7082903443'],
            ],
        ],
        [
            'title'        => 'Youth Mentoring: Career Talk Day',
            'venue'        => 'Secondary school hall, {city}',
            'description'  => 'Share your career journey and mentor teenagers from B40 families in small groups about further studies, scholarships and choosing a job.',
            'requirements' => 'Working adults or final-year university students.',
            'skills'       => ['teaching-tutoring', 'counselling'],
            'start' => '09:00', 'end' => '13:00', 'capacity' => 10,
            'images' => [
                ['url' => 'https://live.staticflickr.com/7234/7374951774_babcaeda25_b.jpg', 'credit' => 'U.S. Fish and Wildlife Service / Flickr (Public Domain)', 'source' => 'https://www.flickr.com/photos/43322816@N08/7374951774'],
                ['url' => 'https://live.staticflickr.com/7077/7374946982_68a90de5b8_b.jpg', 'credit' => 'U.S. Fish and Wildlife Service / Flickr (Public Domain)', 'source' => 'https://www.flickr.com/photos/43322816@N08/7374946982'],
            ],
        ],
    ],

    'health-medical' => [
        [
            'title'        => 'Blood Donation Drive Crew',
            'venue'        => 'Shopping mall concourse, {city}',
            'description'  => 'Help organise a blood donation campaign with the hospital blood bank: welcome donors, manage queues, register donors and serve refreshments after donation.',
            'requirements' => 'Friendly and comfortable talking to the public.',
            'skills'       => ['event-management', 'administration-data-entry', 'first-aid-medical'],
            'start' => '09:00', 'end' => '15:00', 'capacity' => 15,
            'images' => [
                ['url' => 'https://live.staticflickr.com/5033/5851679753_ea73f7180e_b.jpg', 'credit' => 'NATO Training Mission-Afghanistan / Flickr (CC BY-SA 2.0)', 'source' => 'https://www.flickr.com/photos/44825691@N08/5851679753'],
                ['url' => 'https://live.staticflickr.com/5500/12506534664_a87997c60e_b.jpg', 'credit' => 'Matt Hecht / Flickr (Public Domain)', 'source' => 'https://www.flickr.com/photos/76858203@N04/12506534664'],
            ],
        ],
        [
            'title'        => 'Mental Health Awareness Booth',
            'venue'        => 'Community centre, {city}',
            'description'  => 'Staff an awareness booth, share information about stress, anxiety and where to get help, and invite visitors to free counselling sessions run by professionals.',
            'requirements' => 'A short briefing on mental health first aid is provided.',
            'skills'       => ['counselling', 'social-media-marketing'],
            'start' => '10:00', 'end' => '18:00', 'capacity' => 8,
            'images' => [
                ['url' => 'https://live.staticflickr.com/6144/6206341497_b7dd73cc52_b.jpg', 'credit' => 'USAG-Humphreys / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/31687107@N07/6206341497'],
                ['url' => 'https://live.staticflickr.com/2880/9712014008_746aaea719_b.jpg', 'credit' => 'DFID - UK Department for International Development / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/14214150@N02/9712014008'],
            ],
        ],
    ],

    'disaster-relief' => [
        [
            'title'        => 'Flood Relief Kit Packing',
            'venue'        => 'Relief warehouse, {city}',
            'description'  => 'Pack rice, canned food, hygiene items and blankets into relief kits for families evacuated during the monsoon floods. Fast, organised volunteers help us reach more families.',
            'requirements' => 'Able to lift boxes up to 10 kg.',
            'skills'       => ['logistics-coordination', 'physical-labour'],
            'start' => '08:00', 'end' => '17:00', 'capacity' => 60,
            'images' => [
                ['url' => 'https://live.staticflickr.com/4433/36754513902_0e4a7e74bf_b.jpg', 'credit' => 'Chabad.org / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/142668406@N06/36754513902'],
                ['url' => 'https://live.staticflickr.com/4358/36665255623_eab288b604_b.jpg', 'credit' => 'USDAgov / Flickr (Public Domain)', 'source' => 'https://www.flickr.com/photos/41284017@N08/36665255623'],
            ],
        ],
        [
            'title'        => 'Post-Flood House Cleanup',
            'venue'        => 'Flood-affected villages around {city}',
            'description'  => 'Help families clean mud out of their houses after the flood water recedes: shovelling mud, washing floors and moving damaged furniture. Drivers with 4x4 vehicles are needed to transport supplies.',
            'requirements' => 'Boots and gloves required. Tetanus vaccination recommended.',
            'skills'       => ['physical-labour', 'driving'],
            'start' => '08:00', 'end' => '16:00', 'capacity' => 40,
            'images' => [
                ['url' => 'https://live.staticflickr.com/5253/5546427049_f0afabce9a_b.jpg', 'credit' => 'DVIDSHUB / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/28650594@N03/5546427049'],
                ['url' => 'https://live.staticflickr.com/5100/5537579578_55b53e38be_b.jpg', 'credit' => 'DVIDSHUB / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/28650594@N03/5537579578'],
            ],
        ],
    ],

    'animal-welfare' => [
        [
            'title'        => 'Shelter Dog Walking & Care',
            'venue'        => 'Animal shelter, {city}',
            'description'  => 'Walk, bathe and play with rescued dogs, and help clean the kennels at our shelter. Perfect for animal lovers who don\'t mind getting a little dirty.',
            'requirements' => 'Not suitable for people afraid of dogs. Wear old clothes.',
            'skills'       => ['social-care-empathy', 'physical-labour'],
            'start' => '08:00', 'end' => '11:00', 'capacity' => 10,
            'images' => [
                ['url' => 'https://live.staticflickr.com/7473/30011280190_07bb0dc06e_b.jpg', 'credit' => 'Minda Haas Kuhlmann / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/50264926@N02/30011280190'],
                ['url' => 'https://live.staticflickr.com/5833/30222260991_1fd94a934a_b.jpg', 'credit' => 'Minda Haas Kuhlmann / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/50264926@N02/30222260991'],
            ],
        ],
        [
            'title'        => 'Adoption Day Photography',
            'venue'        => 'Pet adoption event, {city}',
            'description'  => 'Take attractive photos and short videos of cats and dogs for our adoption campaign, then help design posts and share them on social media so more animals find homes.',
            'requirements' => 'Bring your own camera or a good smartphone.',
            'skills'       => ['photography-videography', 'social-media-marketing', 'graphic-design'],
            'start' => '10:00', 'end' => '14:00', 'capacity' => 6,
            'images' => [
                ['url' => 'https://live.staticflickr.com/8629/16425379157_3da8c04ca4_b.jpg', 'credit' => 'Isaszas / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/87805257@N00/16425379157'],
                ['url' => 'https://live.staticflickr.com/7487/15056604913_1a49274a33_b.jpg', 'credit' => 'Muffet / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/53133240@N00/15056604913'],
            ],
        ],
    ],

    'food-security' => [
        [
            'title'        => 'Community Kitchen Meal Prep',
            'venue'        => 'Community kitchen, {city}',
            'description'  => 'Cook, portion and pack 500 hot meals for homeless people and low-income families. Experienced home cooks and kitchen helpers are both welcome.',
            'requirements' => 'Hairnets, aprons and gloves provided. Follow food-hygiene rules.',
            'skills'       => ['cooking-food-handling'],
            'start' => '07:00', 'end' => '12:00', 'capacity' => 25,
            'images' => [
                ['url' => 'https://live.staticflickr.com/682/23613550430_db734bdfc7_b.jpg', 'credit' => 'NRCgov / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/69383258@N08/23613550430'],
                ['url' => 'https://live.staticflickr.com/4410/35697224613_64be63e7bf_b.jpg', 'credit' => 'SurfaceWarriors / Flickr (CC BY-SA 2.0)', 'source' => 'https://www.flickr.com/photos/55244200@N05/35697224613'],
            ],
        ],
        [
            'title'        => 'Food Bank Delivery Drivers',
            'venue'        => 'Food bank hub, {city}',
            'description'  => 'Use your own car to deliver monthly food boxes to elderly and disabled people who cannot collect them. Routes are planned for you; petrol allowance is provided.',
            'requirements' => 'Valid driving licence and your own car.',
            'skills'       => ['driving', 'logistics-coordination'],
            'start' => '09:00', 'end' => '14:00', 'capacity' => 15,
            'images' => [
                ['url' => 'https://live.staticflickr.com/4383/37160581901_32ca64f43b_b.jpg', 'credit' => 'bseegov / Flickr (Public Domain)', 'source' => 'https://www.flickr.com/photos/123443813@N05/37160581901'],
                ['url' => 'https://live.staticflickr.com/65535/52372665093_39fb3854eb_b.jpg', 'credit' => 'USDAgov / Flickr (Public Domain)', 'source' => 'https://www.flickr.com/photos/41284017@N08/52372665093'],
            ],
        ],
    ],

    'arts-culture' => [
        [
            'title'        => 'Heritage Walk Guides',
            'venue'        => 'Old town heritage trail, {city}',
            'description'  => 'Guide visitors through the historic old town, sharing stories of its buildings, food and communities. A script and training session are provided. Speaking extra languages is a plus.',
            'requirements' => 'Confident speaking to groups of 10–15 people.',
            'skills'       => ['translation-languages', 'event-management'],
            'start' => '09:00', 'end' => '12:00', 'capacity' => 10,
            'images' => [
                ['url' => 'https://live.staticflickr.com/3318/3415919174_4464cea3c1_b.jpg', 'credit' => 'archer10 (Dennis) / Flickr (CC BY-SA 2.0)', 'source' => 'https://www.flickr.com/photos/22490717@N02/3415919174'],
                ['url' => 'https://live.staticflickr.com/65535/51285457569_fd5f31a98e_b.jpg', 'credit' => 'Onasill - Bill Badzo / Flickr (CC BY-SA 2.0)', 'source' => 'https://www.flickr.com/photos/7156765@N05/51285457569'],
            ],
        ],
        [
            'title'        => 'Community Mural Painting',
            'venue'        => 'Neighbourhood wall, {city}',
            'description'  => 'Paint a large mural with local children celebrating Malaysia\'s multicultural heritage. Artists, designers and complete beginners are all welcome.',
            'requirements' => 'Wear clothes you don\'t mind getting paint on.',
            'skills'       => ['graphic-design', 'event-management'],
            'start' => '08:30', 'end' => '16:00', 'capacity' => 25,
            'images' => [
                ['url' => 'https://live.staticflickr.com/1860/44613322022_7d9f7c4426_b.jpg', 'credit' => 'fabola / Flickr (CC BY-SA 2.0)', 'source' => 'https://www.flickr.com/photos/44124339301@N01/44613322022'],
                ['url' => 'https://live.staticflickr.com/1891/30792575618_93d5c49ffc_b.jpg', 'credit' => 'fabola / Flickr (CC BY-SA 2.0)', 'source' => 'https://www.flickr.com/photos/44124339301@N01/30792575618'],
            ],
        ],
    ],

    'sports-events' => [
        [
            'title'        => 'Charity Run Marshals',
            'venue'        => 'City park start line, {city}',
            'description'  => 'Guide runners along the route, staff water stations and cheer participants at a charity run raising funds for children\'s healthcare. First-aid trained volunteers are needed at medical points.',
            'requirements' => 'Arrive 30 minutes early for briefing. Volunteer T-shirt provided.',
            'skills'       => ['event-management', 'first-aid-medical'],
            'start' => '05:30', 'end' => '10:30', 'capacity' => 60,
            'images' => [
                ['url' => 'https://live.staticflickr.com/4087/4953944080_832c87d12b_b.jpg', 'credit' => 'EG Focus / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/38865853@N03/4953944080'],
                ['url' => 'https://live.staticflickr.com/6050/5897078707_f3b0a72c8b_b.jpg', 'credit' => 'Peter Mooney / Flickr (CC BY-SA 2.0)', 'source' => 'https://www.flickr.com/photos/25874444@N00/5897078707'],
            ],
        ],
        [
            'title'        => 'Special Olympics Sports Day Helpers',
            'venue'        => 'Stadium mini, {city}',
            'description'  => 'Assist athletes with intellectual disabilities during a sports day: set up games, keep scores and encourage every participant. A patient, cheerful attitude matters most.',
            'requirements' => 'Short inclusion briefing before the event.',
            'skills'       => ['social-care-empathy', 'event-management'],
            'start' => '08:00', 'end' => '13:00', 'capacity' => 30,
            'images' => [
                ['url' => 'https://live.staticflickr.com/65535/52027022354_ec6c339562_b.jpg', 'credit' => 'United States Naval Academy Photo Archive / Flickr (Public Domain)', 'source' => 'https://www.flickr.com/photos/49251707@N07/52027022354'],
                ['url' => 'https://live.staticflickr.com/1738/42668841012_d611cef4df_b.jpg', 'credit' => 'presse@brueckenbauen2018 / Flickr (CC0)', 'source' => 'https://www.flickr.com/photos/151872093@N05/42668841012'],
            ],
        ],
    ],

    'technology-digital' => [
        [
            'title'        => 'Smartphone Classes for Seniors',
            'venue'        => 'Community library, {city}',
            'description'  => 'Teach senior citizens one-to-one how to make WhatsApp video calls, use e-wallets safely and spot online scam messages.',
            'requirements' => 'Comfortable with both Android and iPhone.',
            'skills'       => ['it-technical-support', 'teaching-tutoring'],
            'start' => '10:00', 'end' => '12:30', 'capacity' => 10,
            'images' => [
                ['url' => 'https://live.staticflickr.com/7779/17620601506_3fb3e9039e_b.jpg', 'credit' => 'BeyondAccessInitiative / Flickr (CC BY-SA 2.0)', 'source' => 'https://www.flickr.com/photos/93652735@N05/17620601506'],
                ['url' => 'https://live.staticflickr.com/8822/17620602266_d105ec0652_b.jpg', 'credit' => 'BeyondAccessInitiative / Flickr (CC BY-SA 2.0)', 'source' => 'https://www.flickr.com/photos/93652735@N05/17620602266'],
            ],
        ],
        [
            'title'        => 'Website Makeover for Small Charities',
            'venue'        => 'Co-working space, {city}',
            'description'  => 'Help small charities refresh their websites, design social media templates and set up online donation pages in a one-day digital sprint.',
            'requirements' => 'Bring your own laptop.',
            'skills'       => ['it-technical-support', 'graphic-design', 'social-media-marketing'],
            'start' => '09:00', 'end' => '17:00', 'capacity' => 8,
            'images' => [
                ['url' => 'https://live.staticflickr.com/1880/43935596584_3dc3e4e580_b.jpg', 'credit' => 'gdsteam / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/93332172@N03/43935596584'],
                ['url' => 'https://live.staticflickr.com/1403/4732575751_ef8b7ee63c_b.jpg', 'credit' => 'niyam bhushan / Flickr (CC BY 2.0)', 'source' => 'https://www.flickr.com/photos/40299872@N00/4732575751'],
            ],
        ],
    ],

];