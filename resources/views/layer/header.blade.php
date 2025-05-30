<meta charset="utf-8">

<!-- การตั้งค่า default สำหนับหน้าต่างๆ -->
<?php
	if(empty($_title)) 			$_title ='PE LNG CO., LTD.';
	if(empty($_keywords)) 		$_keywords ='';
	if(empty($_description)) 	$_description ='';
?>

    <!-- การตั้งค่าสำหรับ SOE -->
    <title>
        <?php echo $_title;?>
    </title>
    <meta name="keywords" content="<?php echo $_keywords;?>" />
    <meta name="description" content="<?php echo $_description;?>" />
    <meta name="robot" content="index, follow" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="format-detection" content="telephone=no">

    <!-- ดึง css กับ picture มาใช้ -->
    <link type="image/ico" rel="shortcut icon" href="{{ asset('/images') }}">
    <link type="text/css" rel="stylesheet" href="{{ asset('css/menu.css') }}" />
    <link type="text/css" rel="stylesheet" href="{{ asset('css/layout.css') }}" />
