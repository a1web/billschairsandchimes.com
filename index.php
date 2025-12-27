<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php"
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title><?php echo $site_name; ?></title>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="keywords" content="<?php echo $site_keywords; ?>" />
	<meta name="description" content="<?php echo $site_keywords; ?>" />
	<meta name="author" content="<?php echo $site_author; ?>" />
	<link rel="shortcut icon" href="http://www.a1webconsulting.com/favicon.ico" type="image/x-icon" />
	<link type="text/css" rel="Stylesheet" href="/assets/styles/<?php echo $site_key; ?>.css" />
</head>
<body>
<div id="wrapper_container">
  	<div id="wrapper">
    	<div id="header_container">
      		<?php include "header.php" ?>
    	</div>
        <?php include "banner.php" ?>
    	<div id="content_container">
            <?php include "nav.php" ?>
      		<div id="content">
            	<h1>Welcome to Bill's Chairs and Chimes</h1>
                <p>Hi Folks,<br />
                <br />
                	Welcom to Bill's Chairs and Chimes. I started this company because of my love for the outdoors and having fun and relaxing in the out in the outdoors.<br />
                    <br />
                    The story is that Lewis, Big Joe, Jose and I were sitting at Bills Beer Disposal Service on Gerke Island on beautiful evening in the Panhandle of Florida and Big Joe asked me what I was going to do with that pile of sinker pine that I have been dragging around for ten years. As the night progressed we had decided to call it Bill's Chairs and Chimes "Tuned to Nature".<br />
                    <br />
                    We brainstormed for a few days and this is what we decided to start with.<br />
                    </p>
                    <div class="items">
                    	<div class="items_img chair">
                        </div>
                        <div class="items_text">
                        	<p>Resort Style Adirondack Chairs. Made of vergin reclaimed sinker pine. Other woods available such as burmese teak, sinker cypress, pecky cypress, spanish cedar, and IPE just to name a few good outdoor woods.</p>
                        </div>
                    </div>
                    <div class="items">
                    	<div class="items_img chime">
                        </div>
                        <div class="items_text">
                        	<p>The Chimes range of sizes and lengths are endless. All chimes made of aluminum and copper tubing with solid acrylic plates, knockers, and wind catchers. The hanging wire is braided stainless steel. We love the chimes on Gerke's Island where the Gulf breeze make them sing and that makes me smile.</p>
                        </div>
                    </div>
                    <div class="items">
                    	<div class="items_img board">
                        </div>
                        <div class="items_text">
                        	<p>The Long Boards solid acrylic and come in many sizes and colors. Great for tailgating, boats, and the backyard BBQ.</p>
                        </div>
                    </div>
                    <div class="items">
                    	<div class="items_img gong">
                        </div>
                        <div class="items_text">
                        	<p>The Gongs are great for big yards and the hunting or fishing camp. Give it a swing to call the troops for dinner</p>
                        </div>
                    </div>
                    <div class="items">
                    	<div class="items_img cabana">
                        </div>
                        <div class="items_text">
                        	<p>The Cabana Tables are perfect for the pool house or under the lanai. Any size and shape available. Any image can be put on the tables.</p>
                        </div>
                    </div>
                    <div class="items">
                    	<div class="items_img domino">
                        </div>
                        <div class="items_text">
                        	<p>If you like dominos, these are a great place to sit and play. Any image can be put in the center of the table. What a great beer drinking game. We love to play at Bill's Beer Disposal Service.</p>
                        </div>
                    </div>
                    <p>That is the selection for now. New items come as we think them up.</p>
                    <p>Well, Betty is saying it's time to go boating so I am outta here. Thanks for checking out the website and if you have any questions please contact 			<a href="mailto:bill@billschairsandchimes.com">bill@billschairsandchimes.com</a><br />
                    Thanks Again,<br />
                    Bill</p>
            </div>
            <?php include "right_nav.php" ?>
    	</div>
    	<div id="footer_container">
      		<?php include "footer.php" ?>
    	</div>
  	</div>
</div>
</body>
</html>
