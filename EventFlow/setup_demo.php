<?php
require_once 'config.php';

$accounts = [
    ['EventFlow Admin', 'admin@eventflow.test', 'Admin123!', 'admin'],
    ['Demo Organiser', 'organizer@eventflow.test', 'Organizer123!', 'organizer'],
    ['Demo Attendee', 'customer@eventflow.test', 'Customer123!', 'customer']
];

foreach ($accounts as $a) {
    $stmt = db()->prepare('SELECT id FROM users WHERE email=?');
    $stmt->execute([$a[1]]);

    if (!$stmt->fetch()) {
        $stmt = db()->prepare(
            'INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)'
        );
        $stmt->execute([
            $a[0],
            $a[1],
            password_hash($a[2], PASSWORD_DEFAULT),
            $a[3]
        ]);
    }
}

$stmt = db()->prepare('SELECT id FROM users WHERE email=?');
$stmt->execute(['organizer@eventflow.test']);
$organizerId = (int)$stmt->fetchColumn();

$sampleEvents = [
    ['The Creative Lagos Meetup','Networking','A gathering for designers, developers and creative founders.','Landmark Centre','Lagos',20,'10:00',5000,250,'photo-1511795409834-ef04bbd61622'],
    ['Afrobeats Rooftop Experience','Music','An evening of live performances and DJs under the city lights.','Skyline Rooftop','Lagos',35,'18:00',12000,180,'photo-1459749411175-04bf5292ceea'],
    ['Product & Tech Summit','Technology','Explore software careers, AI and the future of African technology.','Eko Convention Hall','Lagos',48,'09:00',8500,400,'photo-1540575467063-178a50c2df87'],
    ['Owerri Food Carnival','Food & Drink','Taste delicious meals and discover local food businesses.','MCC Road','Owerri',55,'12:00',3500,300,'photo-1511795409834-ef04bbd61622'],
    ['Naija Fashion Weekend','Fashion','A showcase of designers, models and African fashion.','Victoria Island','Lagos',65,'14:00',7000,200,'photo-1492684223066-81342ee5ff30'],
    ['Startup Founders Connect','Business','Meet founders, investors and business builders.','Innovation Hub','Abuja',75,'10:00',4000,150,'photo-1517245386807-bb43f82c33c4'],
    ['Live Jazz Under The Stars','Music','A relaxing night of live jazz and acoustic performances.','Garden Lounge','Enugu',85,'19:00',6000,120,'photo-1501386761578-eac5c94b800a'],
    ['Digital Skills Bootcamp','Education','Practical sessions on digital skills and career development.','Federal Polytechnic Nekede','Owerri',95,'09:00',2500,350,'photo-1523580494863-6f3031224c94'],
    ['Fitness & Wellness Festival','Sports','Fitness activities, wellness talks and group workouts.','City Sports Arena','Lagos',105,'07:00',3000,250,'photo-1534258936925-c58bed479fcb'],
    ['African Art Exhibition','Arts & Culture','Discover paintings, sculpture and contemporary African art.','National Gallery','Abuja',115,'11:00',2000,180,'photo-1579783902614-a3fb3927b6a5'],
    ['Comedy Night Live','Entertainment','A night of comedy, laughter and special performances.','Theatre Hall','Port Harcourt',125,'18:00',5000,220,'photo-1524368535928-5b5e00ddc76b'],
    ['Women in Technology Forum','Technology','Connect with women building the future of technology.','Civic Centre','Lagos',135,'10:00',3500,200,'photo-1559223607-a43c990c692c'],
    ['Campus Music Fiesta','Music','A lively campus music experience featuring upcoming artists.','School Event Ground','Owerri',145,'16:00',1500,500,'photo-1506157786151-b8491531f063'],
    ['Real Estate Investment Forum','Business','Learn about property investment and real estate opportunities.','Conference Centre','Abuja',155,'09:00',10000,160,'photo-1497366754035-f200968a6e72'],
    ['Photography Masterclass','Education','Learn photography techniques from experienced creatives.','Creative Studio','Lagos',165,'10:00',4500,80,'photo-1452587925148-ce544e77e70d'],
    ['Street Dance Championship','Arts & Culture','Watch talented dance crews compete and perform.','Town Hall','Benin City',175,'15:00',2500,300,'photo-1508700115892-45ecd05ae2ad'],
    ['Sunday Food & Music Fair','Food & Drink','Enjoy food stalls, music and a family-friendly atmosphere.','Recreation Park','Uyo',185,'12:00',1000,400,'photo-1517248135467-4c7edcad34c4'],
    ['Career & Employment Expo','Networking','Meet employers and learn about career opportunities.','Expo Centre','Lagos',195,'09:00',0,600,'photo-1521737711867-e3b97375f902'],
    ['Gaming & Esports Meetup','Entertainment','Gaming tournaments, networking and esports activities.','Digital Arena','Abuja',205,'13:00',3000,250,'photo-1542751371-adc38448a05e'],
    ['New Year Celebration Concert','Music','Celebrate with live music and an exciting entertainment lineup.','Grand Event Centre','Owerri',215,'18:00',15000,450,'photo-1492684223066-81342ee5ff30']
];

$stmt = db()->prepare(
    'INSERT INTO events
    (organizer_id,title,category,description,venue,city,event_date,event_time,price,capacity,image_url)
    VALUES (?,?,?,?,?,?,?,?,?,?,?)'
);

foreach ($sampleEvents as $i => $ev) {
    $check = db()->prepare('SELECT id FROM events WHERE title=?');
    $check->execute([$ev[0]]);

    if (!$check->fetch()) {
        $image = 'https://images.unsplash.com/' . $ev[9] .
                 '?auto=format&fit=crop&w=1200&q=85';

        $stmt->execute([
            $organizerId,
            $ev[0],
            $ev[1],
            $ev[2],
            $ev[3],
            $ev[4],
            date('Y-m-d', strtotime('+' . $ev[5] . ' days')),
            $ev[6] . ':00',
            $ev[7],
            $ev[8],
            $image
        ]);
    }
}
?>
<!doctype html>
<html>
<head>
    <title>EventFlow Setup</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="setup">
    <h1>EventFlow is ready! 🎉</h1>
    <p>Demo accounts and 20 sample events have been checked and prepared.</p>

    <?php foreach ($accounts as $a): ?>
        <p>
            <b><?= e(ucfirst($a[3])) ?>:</b>
            <?= e($a[1]) ?> / <?= e($a[2]) ?>
        </p>
    <?php endforeach; ?>

    <a class="btn" href="index.php">Explore events ↗</a>
    <p>For security, delete setup_demo.php after running it.</p>
</div>
</body>
</html>