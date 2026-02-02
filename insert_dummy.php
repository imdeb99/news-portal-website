<?php
include 'includes/db.php';

// Function to generate dummy content
function generateContent() {
    return "লরেম ইপসাম ডলর সিট আমেত, কনসেকটেচার অ্যাডিপিস্কিং এলিলিট। নাল্লাম ভেরিয়াস, এনআইএসএল এ ইউইসমড কনডিমেন্টাম, ওডিও ইপসাম টেম্পর এস্ট, ভেল ফিনিবাস ইরস ফেইলিস এ লিবারো। সাসপেন্ডিস পোটেনটি। ডনেক নেক জুস্টো এনআইএসএল। ভিভামাস সডালস লিগুলা ভিটা নাল্লা ফ্যাসিলাইসিস, এ ভলুটপ্যাট মেটাস কনগ।

    সেড ইউ ইউরনা ভিটা এক্স আল্ট্রিসিস ম্যাক্সিমাস। ইন হ্যাক হ্যাবিটাস প্লেটো ডিক্টামস্ট। ফুসce ভেলিত ফেলিস, টেম্পর নন লিগুলা এসি, টিনসিডুন্ট সোলিসিটুডিন নাল্লা। ক্রাস ফাউসিবস এনআইএসএল এসি সেম রুট্রাম, ভিটা সডালস নাল্লা ম্যালেসুয়াডা।";
}

// Fetch Categories
$cats = [];
$result = $conn->query("SELECT * FROM categories");
while($row = $result->fetch_assoc()) {
    $cats[$row['name']] = $row['id'];
}

$news_data = [
    [
        'title' => 'জাতীয় নির্বাচনে নতুন ইশতেহার ঘোষণা',
        'cat' => 'জাতীয়',
        'img' => 'https://via.placeholder.com/800x450?text=Election',
        'breaking' => 1,
        'featured' => 1
    ],
    [
        'title' => 'আজকের আবহাওয়া: বৃষ্টির সম্ভাবনা নেই',
        'cat' => 'সারাদেশ',
        'img' => 'https://via.placeholder.com/800x450?text=Weather',
        'breaking' => 0,
        'featured' => 0
    ],
    [
        'title' => 'বিশ্ববাজারে তেলের দাম কমেছে',
        'cat' => 'অর্থনীতি',
        'img' => 'https://via.placeholder.com/800x450?text=Economy',
        'breaking' => 1,
        'featured' => 0
    ],
    [
        'title' => 'ক্রিকেটে বাংলাদেশের ঐতিহাসিক জয়',
        'cat' => 'খেলাধুলা',
        'img' => 'https://via.placeholder.com/800x450?text=Cricket',
        'breaking' => 1,
        'featured' => 0
    ],
    [
        'title' => 'নতুন সিনেমার শুটিং শুরু করলেন শাকিব',
        'cat' => 'বিনোদন',
        'img' => 'https://via.placeholder.com/800x450?text=Cinema',
        'breaking' => 0,
        'featured' => 0
    ],
    [
        'title' => 'যুক্তরাষ্ট্রে নতুন নীতিমালার প্রস্তাব',
        'cat' => 'আন্তর্জাতিক',
        'img' => 'https://via.placeholder.com/800x450?text=USA',
        'breaking' => 0,
        'featured' => 0
    ],
    [
        'title' => 'শিক্ষাপ্রতিষ্ঠানে ছুটি ঘোষণা',
        'cat' => 'জাতীয়',
        'img' => 'https://via.placeholder.com/800x450?text=Education',
        'breaking' => 1,
        'featured' => 0
    ],
    [
        'title' => 'ফুটবলে ব্রাজিলের নতুন কোচ নিয়োগ',
        'cat' => 'খেলাধুলা',
        'img' => 'https://via.placeholder.com/800x450?text=Football',
        'breaking' => 0,
        'featured' => 0
    ],
    [
        'title' => 'শেয়ার বাজারে বড় পতন',
        'cat' => 'অর্থনীতি',
        'img' => 'https://via.placeholder.com/800x450?text=Market',
        'breaking' => 1,
        'featured' => 0
    ],
    [
        'title' => 'রাজনীতিতে ঐক্যের ডাক দিলেন নেতারা',
        'cat' => 'রাজনীতি',
        'img' => 'https://via.placeholder.com/800x450?text=Politics',
        'breaking' => 0,
        'featured' => 0
    ],
    [
        'title' => 'পদ্মা সেতু দিয়ে রেকর্ড যানবাহন চলাচল',
        'cat' => 'জাতীয়',
        'img' => 'https://via.placeholder.com/800x450?text=Padma+Bridge',
        'breaking' => 0,
        'featured' => 0
    ],
    [
        'title' => 'স্মার্টফোন আসক্তি কমানোর উপায়',
        'cat' => 'মতামত',
        'img' => 'https://via.placeholder.com/800x450?text=Tech',
        'breaking' => 0,
        'featured' => 0
    ],
    [
        'title' => 'ভাইরাল ভিডিও নিয়ে তোলপাড়',
        'cat' => 'ভিডিও',
        'img' => 'https://via.placeholder.com/800x450?text=Video',
        'breaking' => 0,
        'featured' => 0
    ],
    [
        'title' => 'মধ্যপ্রাচ্যে শান্তি আলোচনার প্রস্তাব',
        'cat' => 'আন্তর্জাতিক',
        'img' => 'https://via.placeholder.com/800x450?text=Middle+East',
        'breaking' => 1,
        'featured' => 0
    ],
    [
        'title' => 'শীতে ত্বকের যত্ন নেওয়ার টিপস',
        'cat' => 'বিনোদন',
        'img' => 'https://via.placeholder.com/800x450?text=Lifestyle',
        'breaking' => 0,
        'featured' => 0
    ]
];

// Add more dummy data loop
for($i=1; $i<=15; $i++) {
    $news_data[] = [
        'title' => 'ডামি নিউজ শিরোনাম নাম্বার ' . $i,
        'cat' => array_rand($cats), // Random category key logic needed, actually array_rand returns key
        'img' => 'https://via.placeholder.com/800x450?text=News+' . $i,
        'breaking' => rand(0, 1),
        'featured' => 0
    ];
}

// Fix array_rand issue above by getting keys
$cat_names = array_keys($cats);

foreach ($news_data as $news) {
    $title = $news['title'];
    
    // Check if random cat logic is needed
    if(!isset($cats[$news['cat']])) {
         $cat_name = $cat_names[array_rand($cat_names)];
         $cat_id = $cats[$cat_name];
    } else {
        $cat_id = $cats[$news['cat']];
    }

    $slug = strtolower(str_replace(' ', '-', $title)) . '-' . time() . '-' . rand(100,999);
    $content = generateContent();
    $img = $news['img'];
    $breaking = $news['breaking'];
    $featured = $news['featured'];
    $views = rand(10, 5000);

    $sql = "INSERT INTO news (title, slug, content, category_id, image, is_breaking, is_featured, views) 
            VALUES ('$title', '$slug', '$content', '$cat_id', '$img', '$breaking', '$featured', '$views')";
    
    if ($conn->query($sql) === TRUE) {
        echo "News inserted: $title <br>";
    } else {
        echo "Error: " . $conn->error . "<br>";
    }
}

echo "<h3>Dummy Data Insertion Completed</h3>";
?>
