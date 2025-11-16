<?php
/* 
Pro Mass Mailer GENZ v2.1 — 
Copyright © 2025 Mister Klio.
GitHub: https://github.com/misterklio 

*/
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['health'])) {
    header('Content-Type: application/json');
    header('Cache-Control: no-store');
    $mailAvailable = function_exists('mail');
    $platform = PHP_OS_FAMILY;
    $sendmailPath = ini_get('sendmail_path');
    $path = $sendmailPath ? preg_split('/\s+/', $sendmailPath)[0] : '';
    $sendmailExists = $path ? file_exists($path) : file_exists('/usr/sbin/sendmail');
    $smtp = ini_get('SMTP');
    $canSend = $mailAvailable && (($platform === 'Windows' && $smtp) || ($platform !== 'Windows' && $sendmailExists));
    $phpVersion = phpversion();
    $phpMajor = null;
    if (preg_match('/^\d+/', $phpVersion, $m)) { $phpMajor = (int)$m[0]; }
    $serverSoftware = isset($_SERVER['SERVER_SOFTWARE']) ? $_SERVER['SERVER_SOFTWARE'] : '';
    $serverAddr = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : gethostbyname(gethostname());
    $clientAddr = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
    $hostname = gethostname();
    $uname = php_uname('s') . ' ' . php_uname('r');
    echo json_encode([
        'success' => $canSend,
        'status' => $canSend ? 'ok' : 'error',
        'message' => $canSend ? 'Server ready to send emails' : 'Server not configured for sending',
        'data' => [
            'mail_available' => $mailAvailable,
            'platform' => $platform,
            'sendmail_path' => $sendmailPath,
            'sendmail_exists' => $sendmailExists,
            'smtp' => $smtp,
            'php_version' => $phpVersion,
            'php_major' => $phpMajor,
            'server_software' => $serverSoftware,
            'server_addr' => $serverAddr,
            'client_addr' => $clientAddr,
            'hostname' => $hostname,
            'server_uname' => $uname
        ]
    ]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recipient'])) {
    ob_start();
    header('Content-Type: application/json');
    header('Cache-Control: no-store');
    error_reporting(E_ALL);
    ini_set('display_errors', 0);

    $sendResponse = function($success, $message, $data = []) {
        if (ob_get_length()) { ob_clean(); }
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'data' => $data
        ]);
        exit;
    };

    $recipient = isset($_POST['recipient']) ? trim($_POST['recipient']) : '';
    $fromName = isset($_POST['fromName']) ? trim($_POST['fromName']) : '';
    $fromEmail = isset($_POST['fromEmail']) ? trim($_POST['fromEmail']) : '';
    $replyTo = isset($_POST['replyTo']) ? trim($_POST['replyTo']) : '';
    $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $mailType = isset($_POST['mailType']) ? trim($_POST['mailType']) : 'html';
    $base64Encode = isset($_POST['base64Encode']) && $_POST['base64Encode'] === '1';
    $emailBody = isset($_POST['emailBody']) ? $_POST['emailBody'] : '';

    if (empty($recipient)) $sendResponse(false, 'Recipient email is required');
    if (empty($fromName)) $sendResponse(false, 'From name is required');
    if (empty($fromEmail)) $sendResponse(false, 'From email is required');
    if (empty($replyTo)) $sendResponse(false, 'Reply-to email is required');
    if (empty($subject)) $sendResponse(false, 'Subject is required');
    if (empty($emailBody)) $sendResponse(false, 'Email body is required');

    if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) $sendResponse(false, 'Invalid recipient email format');
    if (!filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) $sendResponse(false, 'Invalid from email format');
    if (!filter_var($replyTo, FILTER_VALIDATE_EMAIL)) $sendResponse(false, 'Invalid reply-to email format');

    $processedBody = $emailBody;
    if ($base64Encode && $mailType === 'html') {
        $processedBody = base64_decode(base64_encode($emailBody));
    }

    $headers = [];
    $headers[] = 'MIME-Version: 1.0';
    if ($mailType === 'html') {
        $headers[] = 'Content-Type: text/html; charset=UTF-8';
    } else {
        $headers[] = 'Content-Type: text/plain; charset=UTF-8';
    }
    $headers[] = "From: {$fromName} <{$fromEmail}>";
    $headers[] = "Reply-To: {$replyTo}";
    $headers[] = 'X-Mailer: Mass Mailer Pro';
    $headers[] = 'X-Priority: 3';
    $headersString = implode("\r\n", $headers);

    try {
        $mailSent = mail($recipient, $subject, $processedBody, $headersString);
        if ($mailSent) {
            $sendResponse(true, 'Email sent successfully', [
                'recipient' => $recipient,
                'timestamp' => date('Y-m-d H:i:s')
            ]);
        } else {
            $error = error_get_last();
            $errorMessage = $error ? $error['message'] : 'Unknown error occurred';
            $sendResponse(false, 'Failed to send email: ' . $errorMessage);
        }
    } catch (Exception $e) {
        $sendResponse(false, 'Exception occurred: ' . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pro Mass Mailer GENZ v2.1</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Ccircle cx='32' cy='32' r='26' fill='none' stroke='%23222' stroke-width='10'/%3E%3Ccircle cx='32' cy='32' r='26' fill='none' stroke='%238A2BE2' stroke-width='10' stroke-linecap='round' stroke-dasharray='115 180' transform='rotate(-90 32 32)'/%3E%3Cg transform='translate(20,20)'%3E%3Cpath fill='%238A2BE2' d='M1.946 9.315c-.522-.174-.527-.455.01-.634l19.087-6.362c.529-.176.832.12.684.638l-5.454 19.086c-.15.529-.455.547-.679.045L12 14l6-8-8 6-8.054-2.685z'/%3E%3C/g%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/theme/dracula.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
    :root{--primary-color:#6366f1;--secondary-color:#8b5cf6;--success-color:#10b981;--warning-color:#f59e0b;--danger-color:#ef4444;--dark-bg:#0a0a0a;--card-bg:rgba(0,0,0,0.7);--glass-bg:rgba(0,0,0,0.6);--text-primary:#ffffff;--text-secondary:#a0a0a0;--border-color:rgba(255,255,255,0.1);--shadow-color:rgba(0,0,0,0.5);--icon-color:#8A2BE2;--base-font-size:15px;--title-font-size:22px;--button-font-size:15px;--input-font-size:16px;--notification-font-size:14px;--violet-start:#A06CF8;--violet-end:#7B3FE4}
    html{scrollbar-gutter:stable both-edges}body{overflow-y:scroll}*{margin:0;padding:0;box-sizing:border-box}body{font-family:'Inter',Arial,sans-serif;background:var(--dark-bg);color:var(--text-primary);font-size:var(--base-font-size);min-height:100vh;overflow-x:hidden;position:relative;text-size-adjust:100%;-webkit-text-size-adjust:100%;text-rendering:optimizeLegibility;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;line-height:1.5}
    .background-animation{position:fixed;top:0;left:0;width:100%;height:100%;z-index:0;overflow:hidden;pointer-events:none}.sphere{position:absolute;border-radius:50%;filter:blur(80px);opacity:.3;animation:float 20s infinite ease-in-out}.sphere-1{width:400px;height:400px;background:linear-gradient(135deg,#6366f1,#8b5cf6);top:-100px;left:-100px;animation-delay:0s}.sphere-2{width:500px;height:500px;background:linear-gradient(135deg,#ec4899,#8b5cf6);bottom:-150px;right:-150px;animation-delay:7s}.sphere-3{width:350px;height:350px;background:linear-gradient(135deg,#10b981,#3b82f6);top:50%;left:50%;transform:translate(-50%,-50%);animation-delay:14s}@keyframes float{0%,100%{transform:translate(0,0) scale(1)}33%{transform:translate(50px,-50px) scale(1.1)}66%{transform:translate(-50px,50px) scale(.9)}}
    .container{position:relative;z-index:1;max-width:1200px;margin:40px auto;padding:0 20px;perspective:1000px}
    .topbar{display:flex;align-items:center;justify-content:space-between;flex-wrap:nowrap;gap:12px;background:var(--card-bg);backdrop-filter:blur(20px);border:1px solid var(--border-color);border-bottom:none;border-radius:20px 20px 0 0;padding:16px 20px}
    .brand{font-weight:700;letter-spacing:.5px;font-size:var(--base-font-size)}.brand i{color:var(--icon-color)}.nav-links{display:flex;flex-wrap:nowrap;gap:10px}.nav-link{color:var(--text-secondary);text-decoration:none;padding:10px 14px;border-radius:10px;transition:all .2s ease}.nav-link i{margin-right:6px;color:var(--icon-color)}.brand .logo-svg{margin-right:8px;vertical-align:middle}.nav-link:hover{color:var(--text-primary);background:rgba(255,255,255,.06)}.nav-link.active{color:var(--text-primary);background:rgba(99,102,241,.15)}.user-actions{display:flex;gap:10px;flex:0 0 auto}
    .window-controls{display:flex;gap:8px;padding:20px 20px 10px;background:var(--card-bg);backdrop-filter:blur(20px);border-radius:20px 20px 0 0;border:1px solid var(--border-color);border-bottom:none;transform:translateZ(20px)}.control-btn{width:12px;height:12px;border-radius:50%;cursor:pointer;transition:all .3s ease}.control-btn.close{background:#ff5f57}.control-btn.minimize{background:#febc2e}.control-btn.maximize{background:#28c840}.control-btn:hover{transform:scale(1.2);box-shadow:0 0 10px currentColor}.window-title{margin-left:auto;color:rgba(255,255,255,.85);font-weight:600;letter-spacing:.5px;font-size:.95rem}
    .progress-container-main{padding:15px 20px;background:var(--card-bg);backdrop-filter:blur(20px);border-left:1px solid var(--border-color);border-right:1px solid var(--border-color);text-align:center}
    .header{background:var(--card-bg);backdrop-filter:blur(20px);padding:30px;text-align:center;border-left:1px solid var(--border-color);border-right:1px solid var(--border-color);transform:translateZ(20px)}.header h1{font-size:2.5rem;font-weight:700;background:linear-gradient(135deg,var(--primary-color),var(--secondary-color));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;margin-bottom:10px;text-shadow:0 0 30px rgba(99,102,241,.5)}.subtitle{color:var(--text-secondary);font-size:var(--base-font-size)}
    .main-content{display:flex;gap:20px;background:var(--glass-bg);backdrop-filter:blur(20px);border:1px solid var(--border-color);border-top:none;border-radius:0 0 20px 20px;box-shadow:0 20px 60px var(--shadow-color);transform:none;transition:none;min-height:600px}
    .sidebar-left{width:400px;min-width:400px;background:rgba(0,0,0,.3);border-right:1px solid var(--border-color);padding:20px;border-radius:0 0 0 20px;overflow-y:auto;max-height:800px}.sidebar-nav{display:flex;flex-direction:column;gap:6px;margin-bottom:16px}.nav-item{display:flex;align-items:center;gap:10px;color:var(--text-secondary);text-decoration:none;padding:10px 12px;border-radius:10px;transition:all .2s ease}.nav-item:hover{color:var(--text-primary);background:rgba(255,255,255,.06)}.nav-item.active{color:var(--text-primary);background:rgba(99,102,241,.15)}.status-panel{position:sticky;top:0}
    .panel-title{font-size:1.5rem;font-weight:700;margin-bottom:25px;color:var(--text-primary);text-align:center;padding:15px 0;border-bottom:2px solid var(--border-color);background:rgba(99,102,241,.1);border-radius:8px}
    .content-right{flex:1;padding:40px;overflow-y:auto}.page-header{display:flex;align-items:baseline;justify-content:space-between;margin-bottom:10px}.page-title{font-size:var(--title-font-size);font-weight:700}.page-subtitle{color:var(--text-secondary);font-size:var(--base-font-size)}.subscribers-count{margin:8px 0 12px;color:var(--text-secondary)}.subscribers-list{list-style:none;padding-left:0;border:1px solid var(--border-color);border-radius:12px;background:rgba(0,0,0,.4);padding:12px;max-height:300px;overflow-y:auto}.subscribers-list li{padding:8px 10px;border-bottom:1px solid rgba(255,255,255,.06)}.subscribers-list li:last-child{border-bottom:none}
    .email-form{width:100%}.form-group{margin-bottom:25px}.form-row{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:25px}label{display:block;margin-bottom:10px;font-weight:600;color:var(--text-primary);font-size:.95rem}.label-icon{margin-right:8px;font-size:1.1rem}.label-icon i{color:var(--icon-color)}
    input[type=text],input[type=email],select,textarea{width:100%;padding:14px 18px;background:rgba(0,0,0,.4);border:2px solid var(--border-color);border-radius:12px;color:var(--text-primary);font-size:1rem;font-family:inherit;transition:all .3s ease;outline:none}input[type=text]:focus,input[type=email]:focus,select:focus,textarea:focus{border-color:var(--primary-color);background:rgba(0,0,0,.6);box-shadow:0 0 0 4px rgba(99,102,241,.1);transform:translateY(-2px)}textarea{resize:vertical;min-height:100px}#emailBody{min-height:400px}select{cursor:pointer;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23ffffff' d='M6 9L1 4h10z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 15px center;padding-right:40px}.field-hint{display:block;margin-top:8px;font-size:.85rem;color:var(--text-secondary);font-style:italic}
    .checkbox-group{display:flex;align-items:center}.checkbox-label{display:flex;align-items:center;cursor:pointer;user-select:none}input[type=checkbox]{display:none}.checkbox-custom{width:24px;height:24px;border:2px solid var(--border-color);border-radius:6px;margin-right:12px;position:relative;transition:all .3s ease;background:rgba(0,0,0,.4)}input[type=checkbox]:checked+.checkbox-custom{background:var(--primary-color);border-color:var(--primary-color)}input[type=checkbox]:checked+.checkbox-custom::after{content:'✓';position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);color:#fff;font-size:16px;font-weight:700}.checkbox-text{display:flex;align-items:center;font-size:.95rem}
    .progress-container-sidebar{margin-bottom:25px;padding:20px;background:rgba(0,0,0,.5);border:2px solid var(--border-color);border-radius:12px;animation:slideIn .5s ease}@keyframes slideIn{from{opacity:0;transform:translateX(-20px)}to{opacity:1;transform:translateX(0)}}.progress-label{display:flex;justify-content:space-between;margin-bottom:12px;font-weight:600;color:var(--text-primary)}#progressPercent{color:var(--primary-color);font-size:1.1rem}.progress-bar{width:100%;height:30px;background:rgba(0,0,0,.6);border-radius:15px;overflow:hidden;position:relative;box-shadow:inset 0 2px 4px rgba(0,0,0,.3)}.progress-fill{height:100%;background:linear-gradient(90deg,var(--primary-color),var(--secondary-color));border-radius:15px;transition:width .3s ease;position:relative;overflow:hidden}.progress-fill::after{content:'';position:absolute;top:0;left:0;right:0;bottom:0;background:linear-gradient(90deg,transparent,rgba(255,255,255,.3),transparent);animation:shimmer 2s infinite}@keyframes shimmer{0%{transform:translateX(-100%)}100%{transform:translateX(100%)}}.progress-info{margin-top:12px;text-align:center;color:var(--text-secondary);font-size:.9rem}
    .status-messages-sidebar{margin-bottom:20px}.status-title{font-size:1.2rem;font-weight:600;margin:20px 0;color:var(--text-primary);text-align:center;padding:10px;background:rgba(139,92,246,.1);border-radius:8px}.status-messages{max-height:600px;overflow-y:hidden;padding-right:0;min-height:300px}.status-messages{-ms-overflow-style:none;scrollbar-width:none}.status-messages::-webkit-scrollbar{width:0;height:0;display:none}.status-messages::-webkit-scrollbar{width:6px}.status-messages::-webkit-scrollbar-track{background:rgba(0,0,0,.3);border-radius:3px}.status-messages::-webkit-scrollbar-thumb{background:var(--primary-color);border-radius:3px}.status-messages::-webkit-scrollbar-thumb:hover{background:var(--secondary-color)}.status-message{padding:12px 15px;border-radius:8px;margin-bottom:8px;display:flex;align-items:flex-start;gap:10px;font-size:.85rem;animation:slideInLeft .3s ease;box-shadow:0 2px 8px rgba(0,0,0,.3);word-wrap:break-word;transition:opacity .3s ease,transform .3s ease}.status-message.fade-out{opacity:0;transform:translateX(20px)}
    .alert{padding:10px 12px;border-radius:10px;display:flex;align-items:center;gap:10px;transition:all .3s ease;margin-bottom:8px;border-left:4px solid transparent}.alert:hover{transform:scale(1.05)}.alert-icon{height:20px;width:20px;flex-shrink:0}.alert-text{font-size:var(--notification-font-size);font-weight:600}.alert-success{background:rgba(16,185,129,.15);border-left-color:var(--success-color);color:var(--success-color)}.alert-info{background:rgba(99,102,241,.15);border-left-color:var(--primary-color);color:var(--primary-color)}.alert-warning{background:rgba(245,158,11,.15);border-left-color:var(--warning-color);color:var(--warning-color)}.alert-error{background:rgba(239,68,68,.15);border-left-color:var(--danger-color);color:var(--danger-color)}.alert.fade-out{opacity:0;transform:translateX(20px)}@keyframes slideInLeft{from{opacity:0;transform:translateX(-20px)}to{opacity:1;transform:translateX(0)}}.status-message.success{background:rgba(16,185,129,.2);border:2px solid var(--success-color);color:var(--success-color)}.status-message.error{background:rgba(239,68,68,.2);border:2px solid var(--danger-color);color:var(--danger-color)}.status-message.info{background:rgba(99,102,241,.2);border:2px solid var(--primary-color);color:var(--primary-color)}.status-icon{font-size:1.3rem}
    .button-group{display:flex;gap:15px;flex-wrap:wrap;margin-top:30px;justify-content:center}.button-group-sidebar{display:flex;flex-direction:row;gap:10px;margin-top:20px;flex-wrap:wrap;justify-content:center}.btn{flex:1;min-width:150px;padding:16px 30px;border:none;border-radius:12px;font-size:var(--button-font-size);font-weight:600;cursor:pointer;transition:all .3s ease;display:flex;align-items:center;justify-content:center;gap:10px;text-transform:uppercase;letter-spacing:.5px;position:relative;overflow:hidden}.btn-small{padding:12px 20px;font-size:var(--button-font-size);min-width:auto;width:100%}.btn::before{content:'';position:absolute;top:50%;left:50%;width:0;height:0;border-radius:50%;background:rgba(255,255,255,.2);transform:translate(-50%,-50%);transition:width .6s,height .6s}.btn:hover::before{width:300px;height:300px}.btn-icon{font-size:1.2rem}.btn-icon i{color:var(--icon-color)}.btn-primary{background:linear-gradient(135deg,var(--primary-color),var(--secondary-color));color:#fff;box-shadow:0 4px 15px rgba(99,102,241,.4)}.btn-primary:hover{transform:translateY(-3px);box-shadow:0 8px 25px rgba(99,102,241,.6)}.btn-primary:active{transform:translateY(-1px)}.btn-warning{background:linear-gradient(135deg,var(--warning-color),#fb923c);color:#fff;box-shadow:0 4px 15px rgba(245,158,11,.4)}.btn-warning:hover{transform:translateY(-3px);box-shadow:0 8px 25px rgba(245,158,11,.6)}.btn-success{background:linear-gradient(135deg,var(--success-color),#34d399);color:#fff;box-shadow:0 4px 15px rgba(16,185,129,.4)}.btn-success:hover{transform:translateY(-3px);box-shadow:0 8px 25px rgba(16,185,129,.6)}.btn-danger{background:linear-gradient(135deg,var(--danger-color),#f87171);color:#fff;box-shadow:0 4px 15px rgba(239,68,68,.4)}.btn-danger:hover{transform:translateY(-3px);box-shadow:0 8px 25px rgba(239,68,68,.6)}.btn:disabled{opacity:.5;cursor:not-allowed;transform:none!important}
    .server-status{display:flex;align-items:center;gap:12px;margin-top:10px}
    .server-status .btn{flex:none;min-width:auto;width:auto;padding:10px 16px}
    .status-dot{width:10px;height:10px;border-radius:50%;background:var(--text-secondary)}
    .status-good{background:var(--success-color)}
    .status-bad{background:var(--danger-color)}
    .status-unknown{background:var(--text-secondary)}
    .btn-violet{background:linear-gradient(135deg,#6a5acd,#8A2BE2);color:#fff;box-shadow:0 4px 15px rgba(138,43,226,.4)}
    .btn-violet:hover{transform:translateY(-3px);box-shadow:0 8px 25px rgba(138,43,226,.6)}
    .server-meta{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:8px}
    .meta-item{display:flex;align-items:center;gap:8px;color:var(--text-secondary);font-size:.95rem;background:rgba(0,0,0,.3);border:1px solid var(--border-color);border-radius:8px;padding:8px 12px}
    #pauseBtn{width:122px;height:60px;padding:18px 22px 18px 20px;gap:1px;display:flex;justify-content:center;align-items:center;background:rgba(16,185,129,.1);border-radius:16px;border:none;cursor:pointer;color:var(--success-color);box-shadow:none}#pauseBtn:hover{background:rgba(16,185,129,.22)}#pauseBtn .label{font-family:inherit;height:23px;font-size:var(--button-font-size);line-height:24px;color:var(--success-color)}#pauseBtn:hover .svg-icon{animation:pulse .7s linear infinite}
    #cancelBtn{width:122px;height:60px;padding:18px 22px 18px 20px;gap:1px;display:flex;justify-content:center;align-items:center;background:rgba(239,68,68,.1);border-radius:16px;border:none;cursor:pointer;color:var(--danger-color);box-shadow:none}#cancelBtn:hover{background:rgba(239,68,68,.22)}#cancelBtn .label{font-family:inherit;height:23px;font-size:var(--button-font-size);line-height:24px;color:var(--danger-color)}#cancelBtn:hover .svg-icon{animation:pulse .7s linear infinite}
    @keyframes pulse{0%{transform:scale(1)}50%{transform:scale(1.13)}100%{transform:scale(1)}}
    .footer{text-align:center;padding:30px 20px;margin-top:40px;color:var(--text-secondary);font-size:.9rem}.footer p{margin:8px 0}.tech-stack{font-size:.85rem;opacity:.7}
    @media (max-width:1024px){.main-content{flex-direction:column}.sidebar-left{width:100%;min-width:auto;border-right:none;border-bottom:1px solid var(--border-color);border-radius:0;max-height:none}.content-right{padding:30px}}
    @media (max-width:768px){.container{margin:20px auto;padding:0 15px}.topbar{justify-content:center;gap:8px}.nav-links,.user-actions{width:100%;justify-content:center;display:flex;flex-wrap:wrap}.header h1{font-size:2rem}.content-right{padding:25px}.form-row{grid-template-columns:1fr;gap:0}.button-group{flex-direction:column}.btn{width:100%;min-width:auto}.sidebar-left{padding:15px}.status-messages{max-height:300px}.sphere{filter:blur(60px)}.sphere-1{width:300px;height:300px}.sphere-2{width:350px;height:350px}.sphere-3{width:250px;height:250px}}
    @media (max-width:480px){.header h1{font-size:1.5rem}.subtitle{font-size:.9rem}.content-right{padding:20px}.sidebar-left{padding:15px}input[type=text],input[type=email],select,textarea{padding:12px 15px;font-size:.95rem}.btn{padding:14px 25px;font-size:.9rem}.panel-title{font-size:1rem}.status-message{font-size:.8rem;padding:10px 12px}}
    @media (min-width:769px) and (max-width:1024px){.container{max-width:750px}}
    @media print{.background-animation,.window-controls,.button-group,.footer{display:none}body{background:#fff;color:#000}.container{box-shadow:none}}
    .start-send-btn .btn-label{display:block;margin-left:.3em;transition:all .3s ease-in-out;font-size:var(--button-font-size)}.start-send-btn svg{display:block;transform-origin:center center;transition:transform .3s ease-in-out}.start-send-btn:hover .svg-wrapper{animation:fly-1 .6s ease-in-out infinite alternate}.start-send-btn:hover svg{transform:translateX(1.2em) rotate(45deg) scale(1.1)}.start-send-btn:hover .btn-label{opacity:0}.start-send-btn.sending .svg-wrapper{animation:fly-1 .6s ease-in-out infinite alternate}.start-send-btn.sending svg{transform:translateX(1.2em) rotate(45deg) scale(1.1)}.start-send-btn.sending .btn-label{display:none}.start-send-btn[disabled]{cursor:not-allowed}.start-send-btn{width:auto;min-width:auto;padding:10px 14px;border-radius:25px;flex-shrink:0;position:relative;font-size:var(--button-font-size);background:linear-gradient(to bottom,var(--violet-start) 0%,var(--violet-end) 100%);color:#fff;box-shadow:0 5px 10px rgba(0,0,0,.2);transition:all .3s}.start-send-btn.btn-small{width:auto}.start-send-btn::before{display:none}.start-send-btn.btn-primary:hover{transform:translateY(-3px);box-shadow:0 8px 15px rgba(0,0,0,.3)}.start-send-btn:active{transform:scale(.95);box-shadow:0 2px 5px rgba(0,0,0,.2)}.start-send-btn .svg-wrapper{display:flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:50%;background-color:rgba(255,255,255,.2);margin-right:.5em;transition:all .3s}.start-send-btn svg{width:18px;height:18px;fill:#fff;transition:all .3s}.start-send-btn:hover .svg-wrapper{background-color:rgba(255,255,255,.5)}.start-send-btn:hover svg{transform:rotate(45deg)}.start-send-btn.sending{justify-content:center}@keyframes fly-1{from{transform:translateY(.1em)}to{transform:translateY(-.1em)}}
    .toggle-inline{display:flex;align-items:center;gap:10px}.toggle-text{color:var(--text-secondary);font-size:var(--input-font-size)}#base64Encode{display:none}.toggleSwitch{display:flex;align-items:center;justify-content:center;position:relative;width:50px;height:30px;background-color:rgb(82,82,82);border-radius:20px;cursor:pointer;transition-duration:.2s}.toggleSwitch::after{content:"";position:absolute;height:10px;width:10px;left:5px;background-color:transparent;border-radius:50%;transition-duration:.2s;box-shadow:5px 2px 7px rgba(8,8,8,.26);border:5px solid #fff}#base64Encode:checked+.toggleSwitch::after{transform:translateX(100%);transition-duration:.2s;background-color:#fff}#base64Encode:checked+.toggleSwitch{background-color:rgb(148,118,255);transition-duration:.2s}
    #resumeBtn{width:122px;height:60px;padding:18px 22px 18px 20px;gap:1px;display:flex;justify-content:center;align-items:center;background:rgba(245,158,11,.1);border-radius:16px;border:none;cursor:pointer;color:var(--warning-color);box-shadow:none}#resumeBtn:hover{background:rgba(245,158,11,.22)}#resumeBtn .label{font-family:inherit;height:23px;font-size:var(--button-font-size);line-height:24px;color:var(--warning-color)}#resumeBtn:hover .svg-icon{animation:pulse .7s linear infinite}
    #skipBtn{width:122px;height:60px;padding:18px 22px 18px 20px;gap:1px;display:flex;justify-content:center;align-items:center;background:rgba(99,102,241,.1);border-radius:16px;border:none;cursor:pointer;color:var(--primary-color);box-shadow:none}#skipBtn:hover{background:rgba(99,102,241,.22)}#skipBtn .label{font-family:inherit;height:23px;font-size:var(--button-font-size);line-height:24px;color:var(--primary-color)}#skipBtn:hover .svg-icon{animation:pulse .7s linear infinite}
    .modern-save-btn{font-family:inherit;font-size:var(--button-font-size);background:#212121;color:#fff;fill:#9b9999;padding:.7em 1em;padding-left:.9em;display:flex;align-items:center;cursor:pointer;border:none;border-radius:15px;font-weight:1000}.modern-save-btn span{display:block;margin-left:.3em;transition:all .3s ease-in-out}.modern-save-btn svg{display:block;transform-origin:center center;transition:transform .3s ease-in-out}.modern-save-btn:hover{background:#000}.modern-save-btn:hover .svg-wrapper{transform:scale(1.25);transition:.5s linear}.modern-save-btn:hover svg{transform:translateX(1.2em) scale(1.1);fill:#fff}.modern-save-btn:hover span{opacity:0;transition:.5s linear}.modern-save-btn:active{transform:scale(.95)}
    #saveSubscribersBtn{width:122px;height:60px;padding:18px 22px 18px 20px;gap:1px;display:flex;justify-content:center;align-items:center;background:rgba(16,185,129,.1);border-radius:16px;border:none;cursor:pointer;color:var(--success-color);box-shadow:none}#saveSubscribersBtn:hover{background:rgba(16,185,129,.22)}#saveSubscribersBtn .label{font-family:inherit;height:23px;font-size:var(--button-font-size);line-height:24px;color:var(--success-color)}#saveSubscribersBtn:hover .svg-icon{animation:pulse .7s linear infinite}
    #clearSubscribersBtn{width:122px;height:60px;padding:18px 22px 18px 20px;gap:1px;display:flex;justify-content:center;align-items:center;background:rgba(239,68,68,.1);border-radius:16px;border:none;cursor:pointer;color:var(--danger-color);box-shadow:none}#clearSubscribersBtn:hover{background:rgba(239,68,68,.22)}#clearSubscribersBtn .label{font-family:inherit;height:23px;font-size:var(--button-font-size);line-height:24px;color:var(--danger-color)}#clearSubscribersBtn:hover .svg-icon{animation:pulse .7s linear infinite}
    :root{--save-color:#8A2BE2}#saveCampaignBtn,#saveSettingsBtn{width:122px;height:60px;padding:18px 22px 18px 20px;gap:1px;display:flex;justify-content:center;align-items:center;background:rgba(138,43,226,.10);border-radius:16px;border:none;cursor:pointer;color:var(--save-color);box-shadow:none}#saveCampaignBtn:hover,#saveSettingsBtn:hover{background:rgba(138,43,226,.22)}#saveCampaignBtn .label,#saveSettingsBtn .label{font-family:inherit;height:23px;font-size:var(--button-font-size);line-height:24px;color:var(--save-color)}#saveCampaignBtn:hover .svg-icon,#saveSettingsBtn:hover .svg-icon{animation:pulse .7s linear infinite}
    .modal-overlay{position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,.6);backdrop-filter:blur(2px);display:none;align-items:center;justify-content:center;z-index:2000}.cancel-modal-card{width:320px;max-width:90vw;padding:20px;background:var(--card-bg);border:1px solid var(--border-color);border-radius:16px;box-shadow:0 10px 30px var(--shadow-color);text-align:center}.cancel-modal-icon svg{display:block;margin:0 auto 10px}.cancel-modal-title{color:var(--text-primary);font-size:1.25rem;font-weight:700;margin:8px 0 6px}.cancel-modal-text{color:var(--text-secondary);font-size:.9rem;font-weight:600;margin-bottom:14px}.modal-actions{display:flex;gap:10px;justify-content:center}.modal-actions #modalCancelBtn{width:122px;height:60px;padding:18px 22px 18px 20px;gap:1px;display:flex;justify-content:center;align-items:center;background:rgba(239,68,68,.1);border-radius:16px;border:none;cursor:pointer;color:var(--danger-color);box-shadow:none}.modal-actions #modalCancelBtn:hover{background:rgba(239,68,68,.22)}.modal-actions #modalCancelBtn .label{display:none}.modal-actions #modalConfirmBtn{width:122px;height:60px;padding:18px 22px 18px 20px;gap:1px;display:flex;justify-content:center;align-items:center;background:rgba(138,43,226,.10);border-radius:16px;border:none;cursor:pointer;color:var(--save-color);box-shadow:none}.modal-actions #modalConfirmBtn:hover{background:rgba(138,43,226,.22)}.modal-actions #modalConfirmBtn .label{display:none}
    .CodeMirror{height:350px;border:1px solid var(--border-color);border-radius:12px;background:var(--card-bg);color:var(--text-primary);font-size:var(--base-font-size)}.cm-s-dracula.CodeMirror{background:var(--card-bg)}
    .preview-modal-card{width:900px;max-width:95vw;max-height:85vh;padding:0;background:var(--card-bg);border:1px solid var(--border-color);border-radius:16px;box-shadow:0 10px 30px var(--shadow-color);display:flex;flex-direction:column;position:relative}.preview-modal-header{display:flex;justify-content:space-between;align-items:center;padding:12px 16px;border-bottom:1px solid var(--border-color)}.preview-title{font-size:var(--title-font-size)}.preview-container{flex:1}#previewFrame{width:100%;height:100%;border:0;background:#ffffff}.preview-modal-header .btn{margin-left:auto}.preview-modal-header #modalPreviewCloseBtn{position:absolute;top:8px;right:8px;min-width:36px;width:36px;height:36px;padding:0;gap:0;display:flex;justify-content:center;align-items:center;background:rgba(138,43,226,.10);border-radius:18px;border:none;cursor:pointer;color:var(--save-color);box-shadow:none}.preview-modal-header #modalPreviewCloseBtn:hover{background:rgba(138,43,226,.22)}.preview-modal-header #modalPreviewCloseBtn .label{display:none}.preview-modal-header #modalPreviewCloseBtn .svg-icon{width:18px;height:18px}.preview-modal-header #modalPreviewCloseBtn:hover .svg-icon{animation:pulse .7s linear infinite}
    #saveCampaignBtn,#saveSettingsBtn,#previewCampaignBtn,#saveSubscribersBtn{width:122px;height:60px;padding:18px 22px 18px 20px;gap:1px;display:flex;justify-content:center;align-items:center;background:rgba(138,43,226,.10);border-radius:16px;border:none;cursor:pointer;color:var(--save-color);box-shadow:none}#saveCampaignBtn:hover,#saveSettingsBtn:hover,#previewCampaignBtn:hover,#saveSubscribersBtn:hover{background:rgba(138,43,226,.22)}#saveCampaignBtn .label,#saveSettingsBtn .label,#previewCampaignBtn .label,#saveSubscribersBtn .label{font-family:inherit;height:23px;font-size:var(--button-font-size);line-height:24px;color:var(--save-color)}#saveCampaignBtn:hover .svg-icon,#saveSettingsBtn:hover .svg-icon,#previewCampaignBtn:hover .svg-icon,#saveSubscribersBtn:hover .svg-icon{animation:pulse .7s linear infinite}
    </style>
</head>
<body>
    <div class="background-animation"><div class="sphere sphere-1"></div><div class="sphere sphere-2"></div><div class="sphere sphere-3"></div></div>
    <div class="container">
        <div class="topbar">
            <div class="brand">
                <svg class="logo-svg" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 64 64" aria-hidden="true" focusable="false"><circle cx="32" cy="32" r="26" fill="none" stroke="#222" stroke-width="10"/><circle cx="32" cy="32" r="26" fill="none" stroke="#8A2BE2" stroke-width="10" stroke-linecap="round" stroke-dasharray="115 180" transform="rotate(-90 32 32)"/><g transform="translate(20,20)"><path fill="#8A2BE2" d="M1.946 9.315c-.522-.174-.527-.455.01-.634l19.087-6.362c.529-.176.832.12.684.638l-5.454 19.086c-.15.529-.455.547-.679.045L12 14l6-8-8 6-8.054-2.685z"/></g></svg>
                GENZ v2.1
            </div>
            <div class="nav-links">
                <a href="#" class="nav-link active" id="navSendTop"><i class="fas fa-paper-plane"></i> Progress</a>
                <a href="#" class="nav-link" id="navCampaignsTop"><i class="fas fa-bullhorn"></i> Campaigns</a>
                <a href="#" class="nav-link" id="navSubscribersTop"><i class="fas fa-users"></i> Subscribers</a>
                <a href="#" class="nav-link" id="navSettingsTop"><i class="fas fa-cog"></i> Settings</a>
            </div>
            <div class="user-actions">
                <button class="btn btn-small btn-primary start-send-btn" type="button" id="startSendingBtn">
                    <div class="svg-wrapper-1"><div class="svg-wrapper"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"><path fill="none" d="M0 0h24v24H0z"></path><path fill="currentColor" d="M1.946 9.315c-.522-.174-.527-.455.01-.634l19.087-6.362c.529-.176.832.12.684.638l-5.454 19.086c-.15.529-.455.547-.679.045L12 14l6-8-8 6-8.054-2.685z"></path></svg></div></div>
                    <span class="btn-label">Send</span>
                </button>
            </div>
        </div>
        <div class="main-content">
            <div class="sidebar-left">
                <div class="status-panel">
                    <h3 class="panel-title"><span class="label-icon"><i class="fas fa-chart-line"></i></span> Sending Status</h3>
                    <div class="status-messages-sidebar"><h4 class="status-title"><span class="label-icon"><i class="fas fa-envelope-open-text"></i></span> Email Status</h4><div class="status-messages" id="statusMessages"></div></div>
                    <div class="button-group-sidebar">
                        <button type="button" class="btn btn-small" id="pauseBtn" style="display: none;"><svg class="svg-icon" fill="none" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><g stroke="currentColor" stroke-linecap="round" stroke-width="2"><rect height="14" rx="1.5" width="3" x="15" y="5"></rect><rect height="14" rx="1.5" width="3" x="6" y="5"></rect></g></svg><span class="label">Pause</span></button>
                        <button type="button" class="btn btn-small" id="resumeBtn" style="display: none;"><svg class="svg-icon" fill="none" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><g stroke="currentColor" stroke-linecap="round" stroke-width="2"><path d="M8 5v14l11-7z" fill="currentColor" stroke="none"></path></g></svg><span class="label">Resume</span></button>
                        <button type="button" class="btn btn-small" id="skipBtn" style="display: none;"><svg class="svg-icon" fill="none" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><g stroke="currentColor" stroke-linecap="round" stroke-width="2"><path d="M5 5v14"/><path d="M7 12l12-7v14z"/></g></svg><span class="label">Skip</span></button>
                        <button type="button" class="btn btn-small" id="cancelBtn" style="display: none;"><svg class="svg-icon" fill="none" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><g stroke="currentColor" stroke-linecap="round" stroke-width="2"><path d="M6 6l12 12"></path><path d="M18 6l-12 12"></path></g></svg><span class="label">Cancel</span></button>
                    </div>
                </div>
            </div>
            <div class="content-right">
                <section id="sendSection">
                    <div class="page-header"><h2 class="page-title"><i class="fas fa-chart-line"></i> Progress</h2><p class="page-subtitle">Create and send a targeted email blast</p></div>
                    <div class="progress-container-main"><div class="progress-label"><span>Progress</span><span id="progressPercent">0%</span></div><div class="progress-bar"><div class="progress-fill" id="progressFill"></div></div><div class="progress-info"><span id="progressInfo">0 of 0 emails sent</span></div></div>
                    <form id="emailForm" class="email-form">
                        <div class="form-row">
                            <div class="form-group"><label for="mailType"><span class="label-icon"><i class="fas fa-palette"></i></span> Mail Type</label><select id="mailType" name="mailType"><option value="html">HTML</option><option value="plain">Plain Text</option></select></div>
                            <div class="form-group"><label><span class="label-icon"><i class="fas fa-lock"></i></span> Encode HTML in Base64</label><div class="toggle-inline"><input type="checkbox" id="base64Encode" name="base64Encode"><label for="base64Encode" class="toggleSwitch"></label><span class="toggle-text">Enabled</span></div></div>
                        </div>
                        <div class="server-status"><button type="button" class="btn btn-small btn-violet" id="checkServerBtn"><svg class="svg-icon" fill="none" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><g stroke="currentColor" stroke-linecap="round" stroke-width="2"><rect x="3" y="3" width="18" height="6" rx="1"></rect><rect x="3" y="11" width="18" height="6" rx="1"></rect><path d="M7 19h10"></path></g></svg><span class="label">Check Server</span></button><span class="label-icon"><i class="fas fa-signal"></i></span><span id="serverStatusText">Server Status: Unknown</span><span class="status-dot status-unknown" id="serverStatusDot"></span></div>
                        <div class="server-meta">
                            <div class="meta-item"><span class="label-icon"><i class="fab fa-php"></i></span><span>PHP version:</span> <span id="metaPhpVersion">-</span></div>
                            <div class="meta-item"><span class="label-icon"><i class="fas fa-network-wired"></i></span><span>IP system:</span> <span id="metaIpSystem">-</span></div>
                            <div class="meta-item"><span class="label-icon"><i class="fas fa-cogs"></i></span><span>Software System:</span> <span id="metaSoftwareSystem">-</span></div>
                            <div class="meta-item"><span class="label-icon"><i class="fas fa-server"></i></span><span>Server System:</span> <span id="metaServerSystem">-</span></div>
                        </div>
                    </form>
                </section>
                <section id="campaignsSection" style="display:none;">
                    <div class="page-header"><h2 class="page-title"><i class="fas fa-bullhorn"></i> Campaigns</h2><p class="page-subtitle">Create and manage campaign content</p></div>
                    <div class="form-group"><label for="campaignEmailBody"><span class="label-icon"><i class="fas fa-file-alt"></i></span> Email Body</label><textarea id="campaignEmailBody" rows="10" placeholder="Enter your email content here..." required></textarea><span class="field-hint">HTML tags are supported when HTML mail type is selected</span></div>
                    <div class="button-group"><button type="button" class="btn btn-small" id="previewCampaignBtn"><svg class="svg-icon" fill="none" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><g stroke="currentColor" stroke-linecap="round" stroke-width="2"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"></path><circle cx="12" cy="12" r="3" fill="currentColor" stroke="none"></circle></g></svg><span class="label">Preview</span></button><button type="button" class="btn btn-small" id="saveCampaignBtn"><svg class="svg-icon" fill="currentColor" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M22,15.04C22,17.23 20.24,19 18.07,19H5.93C3.76,19 2,17.23 2,15.04C2,13.07 3.43,11.44 5.31,11.14C5.28,11 5.27,10.86 5.27,10.71C5.27,9.33 6.38,8.2 7.76,8.2C8.37,8.2 8.94,8.43 9.37,8.8C10.14,7.05 11.13,5.44 13.91,5.44C17.28,5.44 18.87,8.06 18.87,10.83 18.87,10.94 18.87,11.06 18.86,11.17 20.65,11.54 22,13.13 22,15.04Z"></path></svg><span class="label">SAVE</span></button></div>
                </section>
                <section id="subscribersSection" style="display:none;">
                    <div class="page-header"><h2 class="page-title"><i class="fas fa-users"></i> Subscribers</h2><p class="page-subtitle">Manage the list of recipient emails</p></div>
                    <div class="form-group"><label for="subscribersInput"><span class="label-icon"><i class="fas fa-user-plus"></i></span> Add emails (one per line)</label><textarea id="subscribersInput" rows="6" placeholder="user1@example.com&#10;user2@example.com"></textarea><span class="field-hint">Duplicates are removed automatically</span></div>
                    <div class="button-group"><button type="button" class="btn" id="saveSubscribersBtn"><svg class="svg-icon" fill="none" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><g stroke="currentColor" stroke-linecap="round" stroke-width="2" fill="none"><path d="M5 13l4 4L19 7"></path></g></svg><span class="label">Save</span></button><button type="button" class="btn" id="clearSubscribersBtn"><svg class="svg-icon" fill="none" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><g stroke="currentColor" stroke-linecap="round" stroke-width="2"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M6 6l1 14h10l1-14"></path></g></svg><span class="label">Clear All</span></button></div>
                    <div class="form-group"><p></p><br><label><span class="label-icon"><i class="fas fa-clipboard-list"></i></span> Current list</label><div class="subscribers-count" id="subscribersCount">0 subscriber(s)</div><ul class="subscribers-list" id="subscribersList"></ul></div>
                </section>
                <section id="settingsSection" style="display:none;">
                    <div class="page-header"><h2 class="page-title"><i class="fas fa-cog"></i> Settings</h2><p class="page-subtitle">Configure sender details</p></div>
                    <div class="form-row">
                        <div class="form-group"><label for="settingsFromName"><span class="label-icon"><i class="fas fa-user"></i></span> From Name</label><input type="text" id="settingsFromName" placeholder="John Doe" required></div>
                        <div class="form-group"><label for="settingsFromEmail"><span class="label-icon"><i class="fas fa-envelope"></i></span> From Email</label><input type="email" id="settingsFromEmail" placeholder="sender@example.com" required></div>
                    </div>
                    <div class="form-group"><label for="settingsReplyTo"><span class="label-icon"><i class="fas fa-reply"></i></span> Reply-To Email</label><input type="email" id="settingsReplyTo" placeholder="reply@example.com" required></div>
                    <div class="form-group"><label for="settingsSubject"><span class="label-icon"><i class="fas fa-heading"></i></span> Subject</label><input type="text" id="settingsSubject" placeholder="Your email subject here" required></div>
                    <div class="button-group"><button type="button" class="btn btn-small" id="saveSettingsBtn"><svg class="svg-icon" fill="currentColor" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M22,15.04C22,17.23 20.24,19 18.07,19H5.93C3.76,19 2,17.23 2,15.04C2,13.07 3.43,11.44 5.31,11.14C5.28,11 5.27,10.86 5.27,10.71C5.27,9.33 6.38,8.2 7.76,8.2C8.37,8.2 8.94,8.43 9.37,8.8C10.14,7.05 11.13,5.44 13.91,5.44C17.28,5.44 18.87,8.06 18.87,10.83 18.87,10.94 18.87,11.06 18.86,11.17 20.65,11.54 22,13.13 22,15.04Z"></path></svg><span class="label">SAVE</span></button></div>
                </section>
            </div>
        </div>
        <div class="footer">
            <div style="text-align:center;margin-top:40px;padding:20px;border-top:1px solid rgba(255,255,255,0.1);">
                <div style="color:rgba(255,255,255,0.6);font-size:14px;margin-bottom:5px;">
                    <i class="fas fa-code"></i> Coded with <i class="fas fa-heart" style="color:#ff4757;"></i> by
                </div>
                <div style="color:rgba(255,255,255,0.9);font-size:16px;font-weight:600;letter-spacing:1px;">
                    <i class="fas fa-crown" style="color:#ffd700;"></i> Mister Klio
                </div>
                <div style="color:rgba(255,255,255,0.85);font-size:13px;margin-top:8px;">
                    Pro Mass Mailer GENZ v2.1 • <a href="https://github.com/misterklio" target="_blank" rel="noopener" style="color:#a5b4fc;text-decoration:none;">github.com/misterklio</a> • Telegram @misterklio
                </div>
                <div style="color:rgba(255,255,255,0.5);font-size:12px;margin-top:5px;">© 2025 - All Rights Reserved</div>
                <div style="margin-top:12px;">
                    <a href="https://t.me/Misterklio" target="_blank" rel="noopener" style="color:#24A1DE;text-decoration:none;font-weight:600;">
                        <i class="fab fa-telegram-plane" style="margin-right:8px;"></i> Contact me on Telegram @Misterklio
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div id="cancelModal" class="modal-overlay" aria-hidden="true" style="display:none;"><div class="cancel-modal-card"><div class="cancel-modal-icon"><svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" viewBox="0 0 64 64"><circle cx="32" cy="32" r="26" fill="none" stroke="#222" stroke-width="10"/><circle cx="32" cy="32" r="26" fill="none" stroke="#8A2BE2" stroke-width="10" stroke-linecap="round" stroke-dasharray="115 180" transform="rotate(-90 32 32)"/><g transform="translate(20,20)"><path fill="#8A2BE2" d="M1.946 9.315c-.522-.174-.527-.455.01-.634l19.087-6.362c.529-.176.832.12.684.638l-5.454 19.086c-.15.529-.455.547-.679.045L12 14l6-8-8 6-8.054-2.685z"/></g></svg></div><h2 class="cancel-modal-title">Are you sure?</h2><p class="cancel-modal-text">Do you really want to continue? This process cannot be undone</p><div class="modal-actions"><button type="button" id="modalCancelBtn">Cancel</button><button type="button" id="modalConfirmBtn">Confirm</button></div></div></div>
    <div id="previewModal" class="modal-overlay" aria-hidden="true" style="display:none;"><div class="preview-modal-card"><div class="preview-modal-header"><h3 class="preview-title">Preview</h3><button type="button" id="modalPreviewCloseBtn" class="btn btn-small"><svg class="svg-icon" fill="none" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><g stroke="currentColor" stroke-linecap="round" stroke-width="2"><path d="M6 6l12 12"></path><path d="M18 6l-12 12"></path></g></svg><span class="label">CLOSE</span></button></div><div class="preview-container"><iframe id="previewFrame" title="Email Preview"></iframe></div></div></div>
    <script>
    let isPaused = false;
    let isCancelled = false;
    let currentEmailIndex = 0;
    let totalEmails = 0;
    let emailQueue = [];

    const emailForm = document.getElementById('emailForm');
    const sendBtn = document.getElementById('sendBtn');
    const pauseBtn = document.getElementById('pauseBtn');
    const resumeBtn = document.getElementById('resumeBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const progressFill = document.getElementById('progressFill');
    const progressPercent = document.getElementById('progressPercent');
    const progressInfo = document.getElementById('progressInfo');
    const statusMessages = document.getElementById('statusMessages');
    const startSendingBtn = document.getElementById('startSendingBtn');

    const settingsSection = document.getElementById('settingsSection');
    const fromNameSettings = document.getElementById('settingsFromName');
    const fromEmailSettings = document.getElementById('settingsFromEmail');
    const replyToSettings = document.getElementById('settingsReplyTo');
    const subjectSettings = document.getElementById('settingsSubject');
    const saveSettingsBtn = document.getElementById('saveSettingsBtn');
    const mailTypeField = document.getElementById('mailType');
    const base64EncodeField = document.getElementById('base64Encode');

    const sendSection = document.getElementById('sendSection');
    const campaignsSection = document.getElementById('campaignsSection');
    const subscribersSection = document.getElementById('subscribersSection');
    const subscribersInput = document.getElementById('subscribersInput');
    const saveSubscribersBtn = document.getElementById('saveSubscribersBtn');
    const clearSubscribersBtn = document.getElementById('clearSubscribersBtn');
    const subscribersCount = document.getElementById('subscribersCount');
    const subscribersList = document.getElementById('subscribersList');

    const navSendTop = document.getElementById('navSendTop');
    const navCampaignsTop = document.getElementById('navCampaignsTop');
    const navSubscribersTop = document.getElementById('navSubscribersTop');
    const navSendSide = document.getElementById('navSendSide');
    const navCampaignsSide = document.getElementById('navCampaignsSide');
    const navSubscribersSide = document.getElementById('navSubscribersSide');
    const navSettingsTop = document.getElementById('navSettingsTop');
    const navSettingsSide = document.getElementById('navSettingsSide');

    const cancelModal = document.getElementById('cancelModal');
    const modalCancelBtn = document.getElementById('modalCancelBtn');
    const modalConfirmBtn = document.getElementById('modalConfirmBtn');
    const previewCampaignBtn = document.getElementById('previewCampaignBtn');
    const previewModal = document.getElementById('previewModal');
    const modalPreviewCloseBtn = document.getElementById('modalPreviewCloseBtn');
    const previewFrame = document.getElementById('previewFrame');

    const skipBtn = document.getElementById('skipBtn');
    let canSkipCurrent = false;
    document.addEventListener('DOMContentLoaded', function () {
        loadFormData();
        setupEventListeners();
        renderSubscribers();
        renderCampaign();
        renderSettings();
    });
    function setupEventListeners() {
        emailForm.addEventListener('submit', handleFormSubmit);
        pauseBtn.addEventListener('click', handlePause);
        resumeBtn.addEventListener('click', handleResume);
        if (skipBtn) skipBtn.addEventListener('click', handleSkip);
        cancelBtn.addEventListener('click', handleCancel);

        const formInputs = emailForm.querySelectorAll('input, textarea, select');
        formInputs.forEach((input) => {
            input.addEventListener('input', saveFormData);
        });

        if (fromEmailSettings) fromEmailSettings.addEventListener('blur', validateEmail);
        if (replyToSettings) replyToSettings.addEventListener('blur', validateEmail);
        if (fromNameSettings) fromNameSettings.addEventListener('input', saveSettings);
        if (fromEmailSettings) fromEmailSettings.addEventListener('input', saveSettings);
        if (replyToSettings) replyToSettings.addEventListener('input', saveSettings);

        if (saveSubscribersBtn) {
            saveSubscribersBtn.addEventListener('click', saveSubscribers);
        }
        if (clearSubscribersBtn) {
            clearSubscribersBtn.addEventListener('click', clearSubscribers);
        }

        if (navSendTop) navSendTop.addEventListener('click', () => showSection('send'));
        if (navSubscribersTop) navSubscribersTop.addEventListener('click', () => showSection('subscribers'));
        if (navCampaignsTop) navCampaignsTop.addEventListener('click', () => showSection('campaigns'));
        if (navSendSide) navSendSide.addEventListener('click', () => showSection('send'));
        if (navSubscribersSide) navSubscribersSide.addEventListener('click', () => showSection('subscribers'));
        if (navCampaignsSide) navCampaignsSide.addEventListener('click', () => showSection('campaigns'));

        if (saveCampaignBtn) {
            saveCampaignBtn.addEventListener('click', () => {
                saveCampaign();
                showStatus('Campaign saved', 'success');
            });
        }

        if (navSettingsTop) navSettingsTop.addEventListener('click', () => showSection('settings'));
        if (navSettingsSide) navSettingsSide.addEventListener('click', () => showSection('settings'));
        if (saveSettingsBtn) {
            saveSettingsBtn.addEventListener('click', () => {
                saveSettings();
                showStatus('Settings saved', 'success');
            });
        }

        if (startSendingBtn) {
            startSendingBtn.addEventListener('click', () => {
                showSection('send');
                if (emailForm && typeof emailForm.requestSubmit === 'function') {
                    emailForm.requestSubmit();
                } else if (emailForm) {
                    emailForm.dispatchEvent(new Event('submit', { cancelable: true }));
                }
            });
        }

        if (modalCancelBtn) modalCancelBtn.addEventListener('click', () => closeCancelModal());
        if (modalConfirmBtn) modalConfirmBtn.addEventListener('click', () => {
            isCancelled = true;
            showStatus('Email sending cancelled', 'error');
            closeCancelModal();
            resetForm();
        });

        if (previewCampaignBtn) previewCampaignBtn.addEventListener('click', () => openPreviewModal());
        if (modalPreviewCloseBtn) modalPreviewCloseBtn.addEventListener('click', () => closePreviewModal());
    }
    function setStartSendingVisual(active) {
        if (!startSendingBtn) return;
        if (active) {
            startSendingBtn.classList.add('sending');
            startSendingBtn.disabled = true;
        } else {
            startSendingBtn.classList.remove('sending');
            startSendingBtn.disabled = false;
        }
    }
    function loadFormData() {
        const savedData = localStorage.getItem('massMailerFormData');
        if (savedData) {
            try {
                const data = JSON.parse(savedData);
                mailTypeField.value = data.mailType || 'html';
                base64EncodeField.checked = data.base64Encode || false;
            } catch (e) {}
        }
    }
    function saveFormData() {
        const formData = {
            mailType: mailTypeField.value,
            base64Encode: base64EncodeField.checked,
        };
        localStorage.setItem('massMailerFormData', JSON.stringify(formData));
    }
    function getSettings() {
        const raw = localStorage.getItem('massMailerSettings');
        if (!raw) return { fromName: '', fromEmail: '', replyTo: '', subject: '' };
        try {
            const parsed = JSON.parse(raw);
            return {
                fromName: parsed.fromName || '',
                fromEmail: parsed.fromEmail || '',
                replyTo: parsed.replyTo || '',
                subject: parsed.subject || '',
            };
        } catch (e) {
            return { fromName: '', fromEmail: '', replyTo: '', subject: '' };
        }
    }
    function saveSettings() {
        const settings = {
            fromName: (fromNameSettings?.value || '').trim(),
            fromEmail: (fromEmailSettings?.value || '').trim(),
            replyTo: (replyToSettings?.value || '').trim(),
            subject: (subjectSettings?.value || '').trim(),
        };
        localStorage.setItem('massMailerSettings', JSON.stringify(settings));
    }
    function renderSettings() {
        const s = getSettings();
        if (fromNameSettings) fromNameSettings.value = s.fromName;
        if (fromEmailSettings) fromEmailSettings.value = s.fromEmail;
        if (replyToSettings) replyToSettings.value = s.replyTo;
        if (subjectSettings) subjectSettings.value = s.subject;
    }
    function validateEmail(event) {
        const email = event.target.value.trim();
        if (email && !isValidEmail(email)) {
            event.target.style.borderColor = 'var(--danger-color)';
            showStatus('Invalid email format', 'error');
            return false;
        } else {
            event.target.style.borderColor = 'var(--border-color)';
            return true;
        }
    }
    function isValidEmail(email) {
        const basic = /^(?!.*\.{2})[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
        if (!basic.test(email)) return false;

        const parts = email.split('@');
        if (parts.length !== 2) return false;
        const local = parts[0];
        const domain = parts[1];
        if (local.startsWith('.') || local.endsWith('.')) return false;
        if (domain.startsWith('.') || domain.endsWith('.')) return false;

        const labels = domain.split('.');
        if (labels.length < 2) return false;
        for (let i = 0; i < labels.length; i++) {
            const label = labels[i];
            if (!/^[A-Za-z0-9-]+$/.test(label)) return false;
            if (label.startsWith('-') || label.endsWith('-')) return false;
        }
        return true;
    }
    function getSubscribers() {
        const raw = localStorage.getItem('massMailerSubscribers');
        if (!raw) return [];
        try {
            const parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            return [];
        }
    }
    function setSubscribers(list) {
        const normalized = list.map((e) => e.trim()).filter((e) => e);
        const unique = Array.from(new Set(normalized));
        const invalidList = unique.filter((e) => !isValidEmail(e));
        const valid = unique.filter((e) => isValidEmail(e));
        localStorage.setItem('massMailerSubscribers', JSON.stringify(valid));
        renderSubscribers();
        return {
            total: normalized.length,
            saved: valid.length,
            invalid: invalidList.length,
            invalidList: invalidList,
            duplicates: normalized.length - unique.length,
        };
    }
    function renderSubscribers() {
        if (!subscribersCount || !subscribersList) return;
        const subs = getSubscribers();
        subscribersCount.textContent = subs.length + ' subscriber(s)';
        while (subscribersList.firstChild) subscribersList.removeChild(subscribersList.firstChild);
        subs.forEach((email) => {
            const li = document.createElement('li');
            li.textContent = email;
            subscribersList.appendChild(li);
        });
    }
    function saveSubscribers() {
        const lines = (subscribersInput?.value || '').split('\n');
        const result = setSubscribers(lines);
        if (subscribersInput) subscribersInput.value = '';
        showSection('subscribers');
        if (result.invalid > 0) {
            showStatus(`Invalid emails found: ${result.invalidList.join(', ')}`, 'error', true);
        }
        showStatus(
            `Saved ${result.saved} subscriber(s). Removed ${result.invalid} invalid and ${result.duplicates} duplicate(s).`,
            'success'
        );
    }
    function clearSubscribers() {
        localStorage.removeItem('massMailerSubscribers');
        renderSubscribers();
    }
    function showSection(name) {
        if (!sendSection || !subscribersSection) return;
        const topLinks = [navSendTop, navCampaignsTop, navSubscribersTop, navSettingsTop].filter(Boolean);
        const sideLinks = [navSendSide, navCampaignsSide, navSubscribersSide, navSettingsSide].filter(Boolean);

        if (name === 'send') {
            sendSection.style.display = '';
            if (campaignsSection) campaignsSection.style.display = 'none';
            subscribersSection.style.display = 'none';
            if (settingsSection) settingsSection.style.display = 'none';
            [...topLinks, ...sideLinks].forEach((l) => {
                if (!l) return;
                if (l.id.includes('Send')) l.classList.add('active');
                else l.classList.remove('active');
            });
        } else if (name === 'campaigns') {
            sendSection.style.display = 'none';
            if (campaignsSection) campaignsSection.style.display = '';
            subscribersSection.style.display = 'none';
            if (settingsSection) settingsSection.style.display = 'none';
            [...topLinks, ...sideLinks].forEach((l) => {
                if (!l) return;
                if (l.id.includes('Campaigns')) l.classList.add('active');
                else l.classList.remove('active');
            });
            renderCampaign();
        } else if (name === 'subscribers') {
            sendSection.style.display = 'none';
            if (campaignsSection) campaignsSection.style.display = 'none';
            subscribersSection.style.display = '';
            if (settingsSection) settingsSection.style.display = 'none';
            [...topLinks, ...sideLinks].forEach((l) => {
                if (!l) return;
                if (l.id.includes('Subscribers')) l.classList.add('active');
                else l.classList.remove('active');
            });
            renderSubscribers();
        } else if (name === 'settings') {
            sendSection.style.display = 'none';
            if (campaignsSection) campaignsSection.style.display = 'none';
            subscribersSection.style.display = 'none';
            if (settingsSection) settingsSection.style.display = '';
            [...topLinks, ...sideLinks].forEach((l) => {
                if (!l) return;
                if (l.id.includes('Settings')) l.classList.add('active');
                else l.classList.remove('active');
            });
            renderSettings();
        }
    }
    function handleFormSubmit(event) {
        event.preventDefault();
        isPaused = false;
        isCancelled = false;
        currentEmailIndex = 0;
        statusMessages.innerHTML = '';
        const recipients = getSubscribers();
        if (recipients.length === 0) {
            showStatus('No subscribers found. Add emails in Subscribers.', 'error');
            return;
        }
        const invalidEmails = recipients.filter((email) => !isValidEmail(email));
        if (invalidEmails.length > 0) {
            showStatus(`Invalid emails found: ${invalidEmails.join(', ')}`, 'error', true);
            return;
        }
        emailQueue = recipients;
        totalEmails = emailQueue.length;
        setStartSendingVisual(true);
        updateProgress(0, totalEmails);
        if (sendBtn) sendBtn.style.display = 'none';
        pauseBtn.style.display = 'flex';
        cancelBtn.style.display = 'flex';
        showStatus(`Starting to send ${totalEmails} email(s)...`, 'info');
        sendNextEmail();
    }
    async function sendNextEmail() {
        if (isPaused) {
            showStatus('Email sending paused', 'info');
            return;
        }
        if (isCancelled) {
            showStatus('Email sending cancelled', 'error');
            resetForm();
            return;
        }
        if (currentEmailIndex >= totalEmails) {
            setTimeout(() => {
                while (statusMessages.children.length > 1) {
                    statusMessages.removeChild(statusMessages.lastChild);
                }
            }, 500);
            showStatus(`All ${totalEmails} email(s) sent successfully! 🎉`, 'success');
            resetForm();
            return;
        }

        const recipient = emailQueue[currentEmailIndex];
        const formData = new FormData();
        formData.append('recipient', recipient);

        const s = getSettings();
        if (!s.fromName || !s.fromEmail || !s.replyTo || !s.subject) {
            showStatus('Configure From/Reply-To in Settings before sending.', 'error');
            isCancelled = true;
            resetForm();
            return;
        }
        formData.append('fromName', s.fromName);
        formData.append('fromEmail', s.fromEmail);
        formData.append('replyTo', s.replyTo);
        formData.append('subject', s.subject);
        formData.append('mailType', mailTypeField.value);
        formData.append('base64Encode', base64EncodeField.checked ? '1' : '0');

        const c = getCampaign();
        if (!c.emailBody) {
            showStatus('Add Email Body in Campaigns before sending.', 'error');
            isCancelled = true;
            resetForm();
            return;
        }
        formData.append('emailBody', c.emailBody);

        try {
            const response = await fetch(window.location.pathname, { method: 'POST', body: formData });
            const raw = await response.text();

            if (!response.ok) {
                canSkipCurrent = false;
                showStatus(`Server failed to send emails (HTTP ${response.status}). Body: ${raw.slice(0, 200)}`,'error');
                handlePause();
                return;
            }

            let result = null;
            try {
                result = JSON.parse(raw);
            } catch (parseErr) {
                canSkipCurrent = false;
                showStatus(`Server failed to send emails (non-JSON). Body: ${raw.slice(0, 200)}`,'error');
                handlePause();
                return;
            }

            if (result && result.success) {
                showStatus(`✓ Email sent to ${recipient}`, 'success');
                currentEmailIndex++;
                updateProgress(currentEmailIndex, totalEmails);
                setTimeout(() => sendNextEmail(), 500);
            } else {
                const msg = (result && result.message) ? result.message : 'Unknown server error';
                if (/Invalid recipient email format/i.test(msg)) {
                    canSkipCurrent = true;
                    showStatus(`Server failed to send emails: Invalid recipient email format (${recipient})`, 'error', true);
                    handlePause();
                    return;
                }
                canSkipCurrent = false;
                showStatus(`Server failed to send emails: ${msg}`, 'error');
                handlePause();
                return;
            }
        } catch (error) {
            canSkipCurrent = false;
            showStatus(`Server failed to send emails: ${error.message}`, 'error');
            handlePause();
            return;
        }
    }
    function handlePause() {
        isPaused = true;
        pauseBtn.style.display = 'none';
        if (canSkipCurrent) {
            if (skipBtn) skipBtn.style.display = 'flex';
            resumeBtn.style.display = 'none';
        } else {
            resumeBtn.style.display = 'flex';
            if (skipBtn) skipBtn.style.display = 'none';
        }
        showStatus('Email sending paused', 'info');
    }
    function handleResume() {
        isPaused = false;
        canSkipCurrent = false;
        resumeBtn.style.display = 'none';
        pauseBtn.style.display = 'flex';
        if (skipBtn) skipBtn.style.display = 'none';
        showStatus('Email sending resumed', 'info');
        sendNextEmail();
    }
    function handleSkip() {
        isPaused = false;
        canSkipCurrent = false;
        if (skipBtn) skipBtn.style.display = 'none';
        pauseBtn.style.display = 'flex';
        currentEmailIndex++;
        updateProgress(currentEmailIndex, totalEmails);
        sendNextEmail();
    }
    function handleCancel() { openCancelModal(); }
    function updateProgress(current, total) {
        const percentage = Math.round((current / total) * 100);
        progressFill.style.width = percentage + '%';
        progressPercent.textContent = percentage + '%';
        progressInfo.textContent = `${current} of ${total} emails sent`;
    }
    function showStatus(message, type = 'info', persist = false) {
        const statusDiv = document.createElement('div');
        statusDiv.setAttribute('role', 'alert');
        const baseClass = 'alert';
        const cls =
            type === 'success' ? baseClass + ' alert-success' :
            type === 'error' ? baseClass + ' alert-error' :
            type === 'warning' ? baseClass + ' alert-warning' :
            baseClass + ' alert-info';
        statusDiv.className = cls;

        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('stroke', 'currentColor');
        svg.setAttribute('viewBox', '0 0 24 24');
        svg.setAttribute('fill', 'none');
        svg.setAttribute('class', 'alert-icon');
        svg.setAttribute('xmlns', 'http://www.w3.org/2000/svg');

        const path1 = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path1.setAttribute('d', 'M13 16h-1v-4h1m0-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z');
        path1.setAttribute('stroke-width', '2');
        path1.setAttribute('stroke-linejoin', 'round');
        path1.setAttribute('stroke-linecap', 'round');
        svg.appendChild(path1);

        const text = document.createElement('p');
        text.className = 'alert-text';
        text.textContent = message;

        statusDiv.appendChild(svg);
        statusDiv.appendChild(text);

        statusMessages.insertBefore(statusDiv, statusMessages.firstChild);
        while (statusMessages.children.length > 7) {
            statusMessages.removeChild(statusMessages.lastChild);
        }
        statusMessages.scrollTop = 0;

        if (persist) return;
        const removeDelay = type === 'error' ? 5000 : type === 'warning' ? 3000 : type === 'info' ? 2500 : 2000;
        setTimeout(() => {
            if (statusDiv.parentNode === statusMessages) {
                statusDiv.classList.add('fade-out');
                setTimeout(() => {
                    if (statusDiv.parentNode === statusMessages) {
                        statusMessages.removeChild(statusDiv);
                    }
                }, 300);
            }
        }, removeDelay);
    }
    function resetForm() {
        isPaused = false;
        isCancelled = false;
        currentEmailIndex = 0;
        totalEmails = 0;
        emailQueue = [];
        progressFill.style.width = '0%';
        progressPercent.textContent = '0%';
        progressInfo.textContent = '0 of 0 emails sent';
        if (sendBtn) sendBtn.style.display = 'inline-flex';
        pauseBtn.style.display = 'none';
        resumeBtn.style.display = 'none';
        cancelBtn.style.display = 'none';
        setStartSendingVisual(false);
    }
    function encodeBase64(str) {
        const encoder = new TextEncoder();
        const bytes = encoder.encode(str);
        let binary = '';
        for (let i = 0; i < bytes.length; i++) {
            binary += String.fromCharCode(bytes[i]);
        }
        return btoa(binary);
    }
    function decodeBase64(str) {
        const binary = atob(str);
        const bytes = new Uint8Array(binary.length);
        for (let i = 0; i < binary.length; i++) {
            bytes[i] = binary.charCodeAt(i);
        }
        const decoder = new TextDecoder();
        return decoder.decode(bytes);
    }
    document.querySelectorAll('.control-btn').forEach((btn) => {
        btn.addEventListener('click', function () {
            if (this.classList.contains('close')) {
                if (confirm('Are you sure you want to close?')) { window.close(); }
            } else if (this.classList.contains('minimize')) {
                document.querySelector('.container').style.transform = 'scale(0.8)';
                setTimeout(() => { document.querySelector('.container').style.transform = 'scale(1)'; }, 300);
            } else if (this.classList.contains('maximize')) {
                document.querySelector('.container').style.transform = 'scale(1.05)';
                setTimeout(() => { document.querySelector('.container').style.transform = 'scale(1)'; }, 300);
            }
        });
    });
    const campaignEmailBody = document.getElementById('campaignEmailBody');
    const saveCampaignBtn = document.getElementById('saveCampaignBtn');
    let campaignEditor = null;
    function getCampaign() {
        const raw = localStorage.getItem('massMailerCampaign');
        if (!raw) return { emailBody: '' };
        try {
            const parsed = JSON.parse(raw);
            return { emailBody: parsed.emailBody || '' };
        } catch (e) {
            return { emailBody: '' };
        }
    }
    function saveCampaign() {
        const emailBody = campaignEditor ? campaignEditor.getValue().trim() : (campaignEmailBody?.value || '').trim();
        const payload = { emailBody };
        localStorage.setItem('massMailerCampaign', JSON.stringify(payload));
    }
    function renderCampaign() {
        const c = getCampaign();
        if (campaignEditor) {
            campaignEditor.setValue(c.emailBody || '');
        } else if (campaignEmailBody) {
            campaignEmailBody.value = c.emailBody;
        }
    }
    window.addEventListener('load', function () {
        if (campaignEmailBody && window.CodeMirror && !campaignEditor) {
            campaignEditor = CodeMirror.fromTextArea(campaignEmailBody, {
                mode: 'htmlmixed',
                theme: 'dracula',
                lineNumbers: true,
                lineWrapping: true,
                tabSize: 2,
                indentUnit: 2,
            });
            const c = getCampaign();
            campaignEditor.setValue(c.emailBody || '');
        }
    });
    function openCancelModal(){if(!cancelModal)return;cancelModal.style.display='flex';document.body.style.overflow='hidden'}function closeCancelModal(){if(!cancelModal)return;cancelModal.style.display='none';document.body.style.overflow=''}
    function openPreviewModal(){if(!previewModal||!previewFrame)return;const raw=campaignEditor?campaignEditor.getValue():(campaignEmailBody?.value||'');const trimmed=(raw||'').trim();const isFullDoc=/^<!doctype|<html/i.test(trimmed);const boiler='<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Email Preview</title><style>body{font-family:Inter,Arial,sans-serif;line-height:1.6;margin:0;padding:16px;color:#222;background:#fff}</style></head><body>CONTENT</body></html>';const html=isFullDoc?trimmed:boiler.replace('CONTENT',trimmed||'No content');previewModal.style.display='flex';document.body.style.overflow='hidden';previewFrame.setAttribute('srcdoc',html)}
    function closePreviewModal(){if(!previewModal)return;previewModal.style.display='none';document.body.style.overflow=''}
    </script>
    <script>
    (function(){
        function bind(){
            const checkServerBtn=document.getElementById('checkServerBtn');
            const serverStatusDot=document.getElementById('serverStatusDot');
            const serverStatusText=document.getElementById('serverStatusText');
            const metaPhpVersion=document.getElementById('metaPhpVersion');
            const metaIpSystem=document.getElementById('metaIpSystem');
            const metaSoftwareSystem=document.getElementById('metaSoftwareSystem');
            const metaServerSystem=document.getElementById('metaServerSystem');
            async function checkServerStatus(){if(serverStatusText)serverStatusText.textContent='Server Status: Checking...';if(serverStatusDot)serverStatusDot.className='status-dot status-unknown';try{const url=window.location.pathname+'?health=1';const response=await fetch(url,{method:'GET'});const raw=await response.text();let result=null;try{result=JSON.parse(raw)}catch(e){if(window.showStatus)showStatus(`Server health check failed: ${raw.slice(0,200)}`,'error');if(serverStatusText)serverStatusText.textContent='Server Status: Bad';if(serverStatusDot)serverStatusDot.className='status-dot status-bad';if(metaPhpVersion)metaPhpVersion.textContent='-';if(metaIpSystem)metaIpSystem.textContent='-';if(metaSoftwareSystem)metaSoftwareSystem.textContent='-';if(metaServerSystem)metaServerSystem.textContent='-';return}const ok=result&&(result.status==='ok'||result.success);if(ok){if(serverStatusText)serverStatusText.textContent='Server Status: Good';if(serverStatusDot)serverStatusDot.className='status-dot status-good'}else{if(serverStatusText)serverStatusText.textContent='Server Status: Bad';if(serverStatusDot)serverStatusDot.className='status-dot status-bad';if(window.showStatus)showStatus(result&&result.message?result.message:'Server not configured for sending','error')}const d=result&&result.data?result.data:{};const major=(d.php_major!==undefined&&d.php_major!==null)?d.php_major:(d.php_version?d.php_version.split('.')[0]:'-');if(metaPhpVersion)metaPhpVersion.textContent=major;if(metaIpSystem)metaIpSystem.textContent=(d.hostname?d.hostname+' ':'')+(d.server_addr?`(${d.server_addr})`:'');if(metaSoftwareSystem)metaSoftwareSystem.textContent=d.server_software||'-';if(metaServerSystem)metaServerSystem.textContent=d.server_uname||'-'}catch(err){if(serverStatusText)serverStatusText.textContent='Server Status: Bad';if(serverStatusDot)serverStatusDot.className='status-dot status-bad';if(metaPhpVersion)metaPhpVersion.textContent='-';if(metaIpSystem)metaIpSystem.textContent='-';if(metaSoftwareSystem)metaSoftwareSystem.textContent='-';if(metaServerSystem)metaServerSystem.textContent='-';if(window.showStatus)showStatus(`Server health check error: ${err.message}`,'error')}}
            window.checkServerStatus=checkServerStatus;
            if(checkServerBtn)checkServerBtn.addEventListener('click',checkServerStatus);
            checkServerStatus();
        }
        if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',bind)}else{bind()}
    })();
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/xml/xml.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/javascript/javascript.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/css/css.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/htmlmixed/htmlmixed.min.js"></script>
</body>
</html>
