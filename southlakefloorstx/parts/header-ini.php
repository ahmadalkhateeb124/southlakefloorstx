<?php


// Remove HTML tags and decode entities
$rawDescription = strip_tags($web_info[0]['About']);

// Truncate to 160 characters
$metaDescription = mb_substr($rawDescription, 0, 160);

// Safely escape for HTML
$escapedDescription = htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8');
$KeyWords = mysqli_real_escape_string($conn, $web_info[0]['KeyWords']);

$PT = true;


if ($requestUrl == 'Service') {

    $ServiceName = mysqli_real_escape_string($conn, str_replace('_', ' ', $SP));
$Service = [];
$query = mysqli_query($conn, "SELECT * FROM Services where TitleEn='$ServiceName'");
while ($row = mysqli_fetch_assoc($query)) {
    $title = $row['Title' . $lang];
    $Photo = 'assets/images/services/' . $row['Photo'];
    $Service[] = $row;
}


$ShareUrl = "https://k14n.com/Service/$SP";

    $PageTitle = $Service[0]['Title'.$lang];
    $rawDescription = strip_tags($Service[0]['Content'.$lang]);

// Truncate to 160 characters
$metaDescription = mb_substr($rawDescription, 0, 160);

// Safely escape for HTML
$escapedDescription = htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8');


}
elseif ($requestUrl == 'BlogPost') {
    $PostName = base64_decode($SP);


    $sql = "SELECT * FROM Blogs WHERE TitleEn = '$PostName'";
    $result = mysqli_query($conn, $sql);
    $blog = mysqli_fetch_assoc($result);
    
    $sql = "SELECT Code FROM PostCodeBox WHERE PostID = {$blog['BlogID']}";
    $result = mysqli_query($conn, $sql);
    $blog['CodeBoxes'] = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $blog['CodeBoxes'][] = $row['Code'];
    }
    
    $title = $blog['Title' . $lang];
        $Photo = $blog['Photo'];
    
    
    $ShareUrl = "https://k14n.com/BlogPost/$SP";
    $Title = 'k14n';
    $Media = 'https://k14n.com/uploads/'.$Photo;
    
    $PageTitle = $blog['Title'.$lang];

$KeyWords = mysqli_real_escape_string($conn, $blog['KeyWords']);
    
$rawDescription = strip_tags($blog['Content'.$lang]);

// Truncate to 160 characters
$metaDescription = mb_substr($rawDescription, 0, 160);

// Safely escape for HTML
$escapedDescription = htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8');


}elseif ($requestUrl == '/') {
    $PageTitle = CheckLang('الرئيسية','Home');

}
else {
    $PageTitle = $requestUrl;
}