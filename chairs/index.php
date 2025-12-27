<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php"
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title><?php echo $site_name; ?> :: Chairs</title>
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
            	<h1>Adirondack Chairs</h1>
            	<div class="items">
            		<div class="items_img chair">
                	</div>
                	<div class="items_text">
                		<p>Resort Style Adirondack Chairs. Made of vergin reclaimed sinker pine. Other woods available such as burmese teak, sinker cypress, pecky cypress, spanish cedar, and IPE just to name a few good outdoor woods.</p>
                	</div>
            	</div>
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
