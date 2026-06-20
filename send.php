<?php
$email2="Bunion40@yandex.ru";
$headers  =  'MIME-Version: 1.0' . "\r\n";
	$headers .=  'Content-type: text/html; charset=UTF-8' . "\r\n";
	$headers .=  'To: <'.$email2.'>, '."\r\n";
	$headers .=  'From: <trimmermini4200>' . "\r\n";
$subject2    = "Новая заявка"; 
$message2    = "
<br>Имя: ".$_POST['name']."
<br>Телефон: ".$_POST['phone']."
<br>IP-адрес посетителя: ".@$_SERVER['REMOTE_ADDR']."
";
$mail=mail($email2, $subject2, $message2, $headers);
if($mail==true){
?>
<html>
<head>
    <title>Спецпредложение от нашего интернет-магазина, товары по супер цене! Скидки до 80%.</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="upsell/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="upsell/favicon.ico" type="image/x-icon">
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,300,500,300italic,700&subset=latin,cyrillic'
          rel='stylesheet' type='text/css'>
    <link media="all" href="upsell/mainup.css" rel="stylesheet" type="text/css"/>
    <link media="all" href="upsell/hint.css" rel="stylesheet" type="text/css"/>
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script type="text/javascript" src="upsell/jquery.placeholder.js"></script>
    <script type="text/javascript" src="upsell/init.js"></script>
    <script>
        var comments = JSON.parse('[]');
        var openedComments = 0;
    </script>





    <link rel="stylesheet" type="text/css" href="upsell/roboto.css">
    <script src="upsell/jquery.js" type="text/javascript"></script>
    <script src="upsell/plugins.js" type="text/javascript"></script>
    
    
    <!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1402616760727344');
fbq('track', 'Lead');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1402616760727344&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
    
    
 
</head>
<body class="man">
<div class="section block-1">
    <div class="wrap">
        <img src="upsell/call-man.png" alt="">

        <div class="top-title">
            <h2>Спасибо, Ваш заказ принят!</h2>
			 

            <div>Наш оператор свяжется с вами</div>
            <p>Александр, старший менеджер отдела продаж</p>
        </div>
    </div>
</div>
<div class="section block-2">
    <div class="wrap">
        <h1>Для всех клиентов у нас есть эксклюзивное предложение!</h1>

        <p>Вы можете сделать дополнительный заказ с максимальной скидкой  к&nbsp;заказу&nbsp;прямо&nbsp;сейчас:</p>
    </div>
</div>
<div class="section block-3">
    <div class="wrap">
                    <div class="tov-item tov-rate-1 clearfix"> <!--rating 4,5-->
                <span class="tov-item-sale">-50%</span>

               <div class="tov-left-cont">
                    <div class="tov-gal clearfix">
                        <div class="tov-gal-big">
                            <img src="upsell/1up.jpg" class="image0" alt="">
                        </div>
                        
                    </div>
                    <ul class="tov-adv clearfix">
                        <li class="hint hint--top  hint--info" data-hint="Гарантия качества"></li>
                        <li class="hint hint--top  hint--info" data-hint="Доставка в течение 1-5 рабочих дней"></li>
                        <li class="hint hint--top  hint--info" data-hint="Оплата товара при получении"></li>
                    </ul>
                </div>
                <div class="tov-info">
                    <h3>Колеса для триммера</h3>

                    <div class="tov-info-rate"></div>
                    <div class="tov-info-cost">
                        <span class="old-cost">1200                          <small>сом</small></span>
                        <span class="new-cost">600                       <small>сом</small></span>
                    </div>
                    <p class="tov-info-text"><p><span style="font-weight: 400;"> Колесная база позволяет катить триммер, что еще больше облегчает работу.</span></p></p>
                    <form action="dob.php" method="post">
					<input type="hidden" name="dob" value="footmate1800">
					 <input type="submit" value="Добавить   " class="tov-button animate">
					   </form>
                </div>
            </div>
        
      
        
    </div>
    
    
	
	<div class="wrap">
                    <div class="tov-item tov-rate-1 clearfix"> <!--rating 4,5-->
                <span class="tov-item-sale">-50%</span>

               <div class="tov-left-cont">
                    <div class="tov-gal clearfix">
                        <div class="tov-gal-big">
                            <img src="upsell/2up.jpg" class="image0" alt="">
                        </div>
                        
                    </div>
                    <ul class="tov-adv clearfix">
                        <li class="hint hint--top  hint--info" data-hint="Гарантия качества"></li>
                        <li class="hint hint--top  hint--info" data-hint="Доставка в течение 1-5 рабочих дней"></li>
                        <li class="hint hint--top  hint--info" data-hint="Оплата товара при получении"></li>
                    </ul>
                </div>
                <div class="tov-info">
                    <h3>Дополнительный литьевой аккумулятор для триммера</h3>

                    <div class="tov-info-rate"></div>
                    <div class="tov-info-cost">
                        <span class="old-cost">1200                          <small>сом</small></span>
                        <span class="new-cost">600                       <small>сом</small></span>
                    </div>
                    <p class="tov-info-text"><p><span style="font-weight: 400;"> Дополнительный аккумулятор поможет не прекращать работу!</span></p></p>
                    <form action="dob.php" method="post">
					<input type="hidden" name="dob" value="footmate1800">
					 <input type="submit" value="Добавить   " class="tov-button animate">
					   </form>
                </div>
            </div>
        
      
        
    </div>
	
	
	
	
	
	<div class="wrap">
                    <div class="tov-item tov-rate-1 clearfix"> <!--rating 4,5-->
                <span class="tov-item-sale">-50%</span>

               <div class="tov-left-cont">
                    <div class="tov-gal clearfix">
                        <div class="tov-gal-big">
                            <img src="upsell/3up.jpg" class="image0" alt="">
                        </div>
                        
                    </div>
                    <ul class="tov-adv clearfix">
                        <li class="hint hint--top  hint--info" data-hint="Гарантия качества"></li>
                        <li class="hint hint--top  hint--info" data-hint="Доставка в течение 1-5 рабочих дней"></li>
                        <li class="hint hint--top  hint--info" data-hint="Оплата товара при получении"></li>
                    </ul>
                </div>
                <div class="tov-info">
                    <h3>2 Металлических лезвия для триммера</h3>

                    <div class="tov-info-rate"></div>
                    <div class="tov-info-cost">
                        <span class="old-cost">600                          <small>сом</small></span>
                        <span class="new-cost">300                       <small>сом</small></span>
                    </div>
                    <p class="tov-info-text"><p><span style="font-weight: 400;"> 2 Металлических лезвия которые заменят СОТНИ пластиковых!</span></p></p>
                    <form action="dob.php" method="post">
					<input type="hidden" name="dob" value="footmate1800">
					 <input type="submit" value="Добавить   " class="tov-button animate">
					   </form>
                </div>
            </div>
        
      
        
    </div>
	
	
    
    
    <div class="wrap">
                    <div class="tov-item tov-rate-1 clearfix"> <!--rating 4,5-->
                <span class="tov-item-sale">-50%</span>

               <div class="tov-left-cont">
                    <div class="tov-gal clearfix">
                        <div class="tov-gal-big">
                            <img src="upsell/4up.jpg" class="image0" alt="">
                        </div>
                        
                    </div>
                    <ul class="tov-adv clearfix">
                        <li class="hint hint--top  hint--info" data-hint="Гарантия качества"></li>
                        <li class="hint hint--top  hint--info" data-hint="Доставка в течение 1-3 рабочих дней"></li>
                        <li class="hint hint--top  hint--info" data-hint="Оплата товара при получении"></li>
                    </ul>
                </div>
                <div class="tov-info">
                    <h3>Аккумуляторная пила</h3>

                    <div class="tov-info-rate"></div>
                    <div class="tov-info-cost">
                        <span class="old-cost">5980                          <small>сом</small></span>
                        <span class="new-cost">2990                       <small>сом</small></span>
                    </div>
                    <p class="tov-info-text"><p><span style="font-weight: 400;"> Беспроводная свобода
Не нужно думать о том, где находится розетка и искать удлинитель к месту вашей работы. Мини-пила работает от литий-ионного аккумулятора, что обеспечивает ей свободу движений и никаких проблем с подключением.</span></p></p>
                    <form action="dob.php" method="post">
					<input type="hidden" name="dob" value="footmate1800">
					 <input type="submit" value="Добавить   " class="tov-button animate">
					   </form>
                </div>
            </div>
        
      
        
    </div>
    
    
    
     

	


</div>


<div class="section footer">
    <div class="wrap clearfix">
        <div class="left clearfix">
            <p><b> </b><br/><span>Дарим покупателям радость с 2013 года.</span></p>
        </div>
        <div class="right"><p>Copyright (c) 2019<br/> </p></div>
    </div>
</div>


</body>
</html>
<?
}else{
    echo "no";
}
?>
