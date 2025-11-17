<?php   
//Basic Variables
$title = "Perfect";
$artist = "Ed Sheeran";
$mood = "Romantic";

//Numeric Variables
$verseCount = 3;
$chorusRepeat = "2";
$totalChorus = $chorusRepeat + 1;

//Noun and Verb Arrays
$nouns = ["darling", "night", "arms", "grass", "song"];
$verbs = ["found", "listen", "follow", "dive", "dancing"];

//Verses stored in an associative array
$verses = [
    "verse1" => [
        "I have ". $verbs[0]. " a love for me,",
        "Darling just ". $verbs[3]. " right in and follow my lead.",
        "Well, I ". $verbs[0]. " a girl, beautiful and sweet."
    ],

    "verse2" => [
        "We were just kids when we fell in love,",
        "Not knowing what it was,",
        "I will not give you up this time."
    ],

    "verse3" => [
        "Baby, I'm ". $verbs[4]. " in the dark,",
        "With you between my ". $nouns[2]. ",",
        "Listening to our favorite ". $nouns[4]. "."
    ]
    ];

//Chorus stored in array
$chorus = [
    "Baby, I'm ". $verbs[4]. " in the dark with you between my arms,",
    "Barefoot on the ". $nouns[3]. ", listening to our favorite ". $nouns[4]. ",",
    "When you said you looked a mess, I whispered underneath my breath,",
    "But you heard it, darling, you look perfect tonight."
];
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>PHP Lyric Remix - <?php echo $title; ?></title>

    <style>
        body {
        font-family: "Times,serif";

        /* Background image + color */
        background: black;
        background-image: url('https://wallpapers.com/images/hd/soulful-singer-ed-sheeran-em4yiqylu74mdh0v.jpg'); 
        background-repeat: repeat-y;
        background-position: right top;
        background-size: 245px 380px;

        margin: 0;
        padding: 0;
        color: black;
        }

        .container {
        width: 70%;
        margin: auto;
        padding: 20px;
        background: grey;
        border-radius: 10px;
        }

        h1, h2 {
        border-bottom: 1px solid black;
        padding-bottom: 5px;
        }

        .section {
        margin-bottom: 25px;
        }

        .lyric-line {
        margin-left: 20px;
        font-size: 17px;
        }

        .info-box {
        background-color: darkgrey;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
        }
        </style>
</head>

<body>

<div class="container">

    <h1>Welcome to My PHP Lyric Remix</h1>

    <div class="info-box">
            <p><strong>Song Title:</strong> <?php echo $title; ?></p>
            <p><strong>Artist:</strong> <?php echo $artist; ?></p>
            <p><strong>Mood:</strong> <?php echo $mood; ?></p>
            <p><strong>Total Verses:</strong> <?php echo $verseCount; ?></p>
            <p><strong>Chorus Repeats:</strong> <?php echo $totalChorus; ?> times</p>
    </div>

    <!-- VERSE 1 -->
    <h2>Verse 1</h2>
    <div class="section">
        <?php foreach ($verses["verse1"] as $line) { ?>
            <p class="lyric-line"><?php echo $line; ?></p>
        <?php } ?>
    </div>

    <!-- CHORUS -->
    <h2>Chorus</h2>
    <div class="section">
        <?php foreach ($chorus as $line) { ?>
            <p class="lyric-line"><?php echo $line; ?></p>
        <?php } ?>
    </div>

    <!-- VERSE 2 -->
    <h2>Verse 2</h2>
    <div class="section">
        <?php foreach ($verses["verse2"] as $line) { ?>
            <p class="lyric-line"><?php echo $line; ?></p>
        <?php } ?>
    </div>

    <!-- CHORUS REPEAT -->
    <h2>Chorus (Repeat)</h2>
    <div class="section">
        <?php foreach ($chorus as $line) { ?>
            <p class="lyric-line"><?php echo $line; ?></p>
        <?php } ?>
    </div>

    <!-- VERSE 3 -->
    <h2>Verse 3</h2>
    <div class="section">
        <?php foreach ($verses["verse3"] as $line) { ?>
            <p class="lyric-line"><?php echo $line; ?></p>
        <?php } ?>
    </div>

    <!-- FINAL CHORUS -->
    <h2>Final Chorus</h2>
    <div class="section">
        <?php foreach ($chorus as $line) { ?>
            <p class="lyric-line"><?php echo $line; ?></p>
        <?php } ?>
    </div>

</div>

</body>
</html>


