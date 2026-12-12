<?php
// 1. PHP - 验证 Name, E-mail，Mobile
$nameErr = $emailErr = $mobileErr =  $messageErr= "";
$name = $email = $mobile = $message = $country = $subject = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   if (empty($_POST["name"])) {
      $nameErr = "Name is required";
      } else {
         $name = test_input($_POST["name"]);
         // 检测名字是否只包含字母跟空格
         if (!preg_match("/^[a-zA-Z ]*$/",$name)) {
         $nameErr = "只允许字母和空格"; 
         }
     }
   
   if (empty($_POST["email"])) {
      $emailErr = "Email is required";
   } else {
      $email = test_input($_POST["email"]);
      // 检测邮箱是否合法
      if (!preg_match("/([\w\-]+\@[\w\-]+\.[\w\-]+)/",$email)) {
         $emailErr = "Invalid email format"; 
      }
   }
     
  if (empty($_POST["mobile"])) {
      $mobileErr = "Mobile is required";
      } else {
         $mobile = test_input($_POST["mobile"]);
         // 检测名字是否只包含字母跟空格
         if (!preg_match("/^\+?[\d ]+$/",$mobile)) {
         $mobileErr = "只允许数字、空格和加号"; 
         }
     }

  if (empty($_POST["message"])) {
      $messageErr = "Message is required";
      } else {
         $message = test_input($_POST["message"]);
         // // 检测 URL 地址是否合法
         if (!preg_match("/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i",$message)) {
         $messageErr = "非法的 URL 的地址"; 
         }
     }

   if (empty($_POST["country"])) {
      $country = "";
   } else {
      $country = test_input($_POST["country"]);
   }

   if (empty($_POST["subject"])) {
      $subject = "";
   } else {
      $subject = test_input($_POST["subject"]);
   }
}
//验证码相关后端的加上后就收不到邮件


  
// 防重复提交表单

// 验证通过，继续处理表单

function test_input($data) {
   $data = trim($data);
   $data = stripslashes($data);
   $data = htmlspecialchars($data);
   return $data;
}



// 发送邮件
use GeoIp2\Database\Reader;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

$mail = new PHPMailer(true);                              // Passing `true` enables exceptions
try {

// 接收表单数据
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
   $country = $_POST['country'] ?? '';
   $mobile = $_POST['mobile'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';
    
 //获取PHP表单提交的IP地址   
function getIpAddress() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

$ip = getIpAddress();

//判断PHP表单提交的IP地址  
require 'geoip2.phar';

 
// This creates the Reader object, which should be reused across
// lookups.
$cityDbReader = new Reader('./GeoLite2-City.mmdb');

// Replace "city" with the appropriate method for your database, e.g.,
// "country".
$record = $cityDbReader->city($ip);

//使用IP-API
function getIPLocation($ip) {
    $cacheFile = "ip_cache/{$ip}.json";
    if (file_exists($cacheFile) && time()-filemtime($cacheFile) < 86400) {
        return json_decode(file_get_contents($cacheFile), true);
    }

    $url = "http://ip-api.com/json/{$ip}?lang=zh-CN";
    $response = file_get_contents($url);
    $data = json_decode($response, true);

    if ($data['status'] == 'success') {
        file_put_contents($cacheFile, $response);
    }
    return $data;
}

$location = getIPLocation($ip);
header('Content-Type: application/json');
$locationShow = "<pre>" . json_encode($location, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";

    //服务器配置
    $mail->CharSet ="UTF-8";                     //设定邮件编码
    $mail->SMTPDebug = 0;                        // 调试模式输出
    $mail->isSMTP();                             // 使用SMTP
    $mail->Host = 'smtp.163.com';                // SMTP服务器
    $mail->SMTPAuth = true;                      // 允许 SMTP 认证
    $mail->Username = 'hgdrhb@163.com';                // SMTP 用户名  即邮箱的用户名
    $mail->Password = 'PEdKmERScbu9RyvZ';             // SMTP 密码  部分邮箱是授权码有效期180天(例如163邮箱)
    $mail->SMTPSecure = 'ssl';                    // 允许 TLS 或者ssl协议
    $mail->Port = 465;                            // 服务器端口 25 或者465 具体要看邮箱服务器支持

    $mail->setFrom('hgdrhb@163.com', 'WebAB');  //发件人，实测名称没按设置的显示
    $mail->addAddress('abhardware@foxmail.com', 'QQ');  // 收件人，实测名称没按设置的显示
    //$mail->addAddress('ellen@example.com');  // 可添加多个收件人
    $mail->addReplyTo('hgdrhb@163.com', 'info'); //回复的时候回复给哪个邮箱 建议和发件人一致
    //$mail->addCC('cc@example.com');                    //抄送
    //$mail->addBCC('bcc@example.com');                    //密送

    //发送附件
   // $mail->addAttachment('xx.pdf','我的附件.pdf');         // 添加附件,并指定名称
    // $mail->addAttachment('../thumb-1.jpg', 'new.jpg');    // 发送附件并且重命名

    //Content
    $mail->isHTML(true);                                  // 是否以HTML文档格式发送  发送后客户端可直接显示对应HTML内容
    $mail->Subject = "客户：$name 提交的表单信息"; //测试能否把名字放在中间
    $mail->Body    = "
        
        <p><strong>姓名：</strong> {$name}</p>
        <p><strong>邮箱：</strong> {$email}</p>
         <p><strong>国家：</strong> {$country}</p>
        <p><strong>手机：</strong> {$mobile}</p>
         <p><strong>主题：</strong> {$subject}</p>
        <p><strong>留言内容：</strong></p>
        <div style='background:#f5f5f5; padding:15px; border-radius:5px;'>
            {$message}
        </div>
        <p><strong>对方IP地址：</strong> {$ip}</p> 
        <p><strong>地理位置信息：</strong>国家: {$record->country->name}({$record->country->names['zh-CN']}) -地区: {$record->mostSpecificSubdivision->name} -城市:{$record->city->name}-网络特征{$record->traits->network}</p>
        <p><strong>使用IP-API：</strong>$locationShow</p>  
         
            ";
    
// 设置邮件正文（JSON美化输出）

// 备选纯文本版本
$mail->AltBody = json_encode($location, JSON_PRETTY_PRINT);
    $mail->AltBody = '纯文本正文如果邮件客户端不支持HTML则显示此内容';
    //$mail->AddEmbeddedImage('logo.png','logo'); //是本地图片显示在附件$logoPath, $logoCid, 'kokwo_full.png'); // 参数必须给全: 文件路径, CID, 文件名(可选)

    $mail->send();

 echo '邮件发送成功';
}catch (Exception $e) {
    echo '邮件发送失败: ', $mail->ErrorInfo;
}


?>
