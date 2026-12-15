<?php

$page_title='File Manager';
$fav_icon='	<link href="data:image/png;base64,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" rel="icon" type="image/png">';

/***************
* Secure Login *
***************/
session_start();

// create password salt
if(!isset($_SESSION['salt'])){
    $_SESSION['salt']=md5(rand(10000,99999));
}

// static access list
/** /

// -EITHER EXTERNAL (multi-page)-
	require_once('../users.php');

/**/

// -OR INTERNAL (single-page)-

$access=array(
// USERNAME/EMAIL	=> PASSWORD,USER-LEVEL
'admin'				=> array('letmein!',0), // e.g. sys admin, username should be email for reporting problems
'guest'				=> array('guest',1)	// e.g. view only

//'[user2]'			=> array('[password]',2),// e.g. visitor
//'[user3]'			=> array('[password]',2)  // e.g. visitor
);

/**/

// ADD DATE TO FILENAMES (archive)
$add_date=0;

if($add_date){
	$dt_header=date('Y-m-d-H-i-s').'---';
}else{
	$dt_header='';
}

// ALLOWED FILE TYPES
$valid_mimes=[
	'audio/mpeg',
	'image/jpeg',
	'image/png',
	'image/gif',
	'image/webp',
	'image/svg+xml',
	'application/pdf',
	'text/csv',
	'application/msword',
	'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
	'application/vnd.ms-excel',
	'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
	'application/vnd.ms-powerpoint',
	'application/vnd.openxmlformats-officedocument.presentationml.presentation',
	'application/zip',
	'application/x-zip-compressed',
	'application/x-7z-compressed',
	'text/plain',
	'text/html',
	'video/mp4',
	'video/mpg',
	'video/webm'
];

// MAXIMUM FILE SIZE
$max_file_size=40000000;

/* CHECK/ADJUST PHP.INI
; Maximum allowed size for uploaded files.
upload_max_filesize = 40M

; Must be greater than or equal to upload_max_filesize
post_max_size = 40M
*/

// logging out
if(isset($_GET['exit'])){
    $_SESSION['passwd']='';
    $_SESSION['salt']=md5(rand(10000,99999));
	session_destroy();
	header('Location:'.parse_url($_SERVER['REQUEST_URI'])['path']);
}

// logging in
if(isset($_POST['password']) && isset($_POST['user'])){
	$_SESSION['user']=$_POST['user'];
	$_SESSION['passwd']=$_POST['password'];
}

// use session salt on passwords
foreach($access as &$y){
	$y[0]=md5($y[0].$_SESSION['salt']);
}
unset($y);

// wrong password
$wrong_password='';
if(isset($_POST['user'])){
	if(isset($_POST['user']) && isset($access[$_POST['user']])){
		if((isset($_POST['password'])) && (isset($_POST['user'])) && ($_SESSION['passwd']!=$access[$_SESSION['user']][0])){
			$wrong_password='<div style="text-align:right;color:#990000;font-family:sans-serif;font-weight:bold;">Sorry, wrong password, if needed, please contact the <a href="mailto:'.array_key_first($access).'?subject=Login Check Request - '.parse_url($_SERVER['REQUEST_URI'])['path'].'&body=Hello%2C%20%0APlease%20check/report%20credentials%20for%20username%20%0A%0A'.urlencode(addslashes($_POST['user'])).'%0A%0AThanks%21">administrator</a>. </div>';
		}
	}else{
		$wrong_password='<div style="text-align:right;color:#990000;font-family:sans-serif;font-weight:bold;">Sorry, no such user, if needed, please contact the <a href="mailto:'.array_key_first($access).'?subject=Login Account Request - '.parse_url($_SERVER['REQUEST_URI'])['path'].'&body=Hello%2C%20%0APlease%20sign%20me%20up.%0A%0AThanks%21">administrator</a>. </div>';
		$_SESSION['passwd']='123';
		$access[$_SESSION['user']][0]='321';
	}
}

// log in validator
if(!(isset($_SESSION['passwd']) && isset($access[$_SESSION['user']][0]) && ($_SESSION['passwd']==$access[$_SESSION['user']][0]))){

    // log in form
    echo'
<!DOCTYPE html><html lang="en-US"><head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width" />
<title>'.$page_title.'</title>
'.$fav_icon.'
<script>
/**** MD5 (Message-Digest Algorithm) * http://www.webtoolkit.info/ ***/
var MD5=function(string){function RotateLeft(lValue,iShiftBits){return(lValue<<iShiftBits)|(lValue>>>(32-iShiftBits))}function AddUnsigned(lX,lY){var lX4,lY4,lX8,lY8,lResult;lX8=(lX&0x80000000);lY8=(lY&0x80000000);lX4=(lX&0x40000000);lY4=(lY&0x40000000);lResult=(lX&0x3FFFFFFF)+(lY&0x3FFFFFFF);if(lX4&lY4){return(lResult^0x80000000^lX8^lY8)}if(lX4|lY4){if(lResult&0x40000000){return(lResult^0xC0000000^lX8^lY8)}else{return(lResult^0x40000000^lX8^lY8)}}else{return(lResult^lX8^lY8)}}function F(x,y,z){return(x&y)|((~x)&z)}function G(x,y,z){return(x&z)|(y&(~z))}function H(x,y,z){return(x^y^z)}function I(x,y,z){return(y^(x|(~z)))}function FF(a,b,c,d,x,s,ac){a=AddUnsigned(a,AddUnsigned(AddUnsigned(F(b,c,d),x),ac));return AddUnsigned(RotateLeft(a,s),b)};function GG(a,b,c,d,x,s,ac){a=AddUnsigned(a,AddUnsigned(AddUnsigned(G(b,c,d),x),ac));return AddUnsigned(RotateLeft(a,s),b)};function HH(a,b,c,d,x,s,ac){a=AddUnsigned(a,AddUnsigned(AddUnsigned(H(b,c,d),x),ac));return AddUnsigned(RotateLeft(a,s),b)};function II(a,b,c,d,x,s,ac){a=AddUnsigned(a,AddUnsigned(AddUnsigned(I(b,c,d),x),ac));return AddUnsigned(RotateLeft(a,s),b)};function ConvertToWordArray(string){var lWordCount;var lMessageLength=string.length;var lNumberOfWords_temp1=lMessageLength+8;var lNumberOfWords_temp2=(lNumberOfWords_temp1-(lNumberOfWords_temp1%64))/64;var lNumberOfWords=(lNumberOfWords_temp2+1)*16;var lWordArray=Array(lNumberOfWords-1);var lBytePosition=0;var lByteCount=0;while(lByteCount<lMessageLength){lWordCount=(lByteCount-(lByteCount%4))/4;lBytePosition=(lByteCount%4)*8;lWordArray[lWordCount]=(lWordArray[lWordCount]|(string.charCodeAt(lByteCount)<<lBytePosition));lByteCount++}lWordCount=(lByteCount-(lByteCount%4))/4;lBytePosition=(lByteCount%4)*8;lWordArray[lWordCount]=lWordArray[lWordCount]|(0x80<<lBytePosition);lWordArray[lNumberOfWords-2]=lMessageLength<<3;lWordArray[lNumberOfWords-1]=lMessageLength>>>29;return lWordArray};function WordToHex(lValue){var WordToHexValue="",WordToHexValue_temp="",lByte,lCount;for(lCount=0;lCount<=3;lCount++){lByte=(lValue>>>(lCount*8))&255;WordToHexValue_temp="0"+lByte.toString(16);WordToHexValue=WordToHexValue+WordToHexValue_temp.substr(WordToHexValue_temp.length-2,2)}return WordToHexValue};function Utf8Encode(string){string=string.replace(/\r\n/g,"\n");var utftext="";for(var n=0;n<string.length;n++){var c=string.charCodeAt(n);if(c<128){utftext+=String.fromCharCode(c)}else if((c>127)&&(c<2048)){utftext+=String.fromCharCode((c>>6)|192);utftext+=String.fromCharCode((c&63)|128)}else{utftext+=String.fromCharCode((c>>12)|224);utftext+=String.fromCharCode(((c>>6)&63)|128);utftext+=String.fromCharCode((c&63)|128)}}return utftext};var x=Array();var k,AA,BB,CC,DD,a,b,c,d;var S11=7,S12=12,S13=17,S14=22;var S21=5,S22=9,S23=14,S24=20;var S31=4,S32=11,S33=16,S34=23;var S41=6,S42=10,S43=15,S44=21;string=Utf8Encode(string);x=ConvertToWordArray(string);a=0x67452301;b=0xEFCDAB89;c=0x98BADCFE;d=0x10325476;for(k=0;k<x.length;k+=16){AA=a;BB=b;CC=c;DD=d;a=FF(a,b,c,d,x[k+0],S11,0xD76AA478);d=FF(d,a,b,c,x[k+1],S12,0xE8C7B756);c=FF(c,d,a,b,x[k+2],S13,0x242070DB);b=FF(b,c,d,a,x[k+3],S14,0xC1BDCEEE);a=FF(a,b,c,d,x[k+4],S11,0xF57C0FAF);d=FF(d,a,b,c,x[k+5],S12,0x4787C62A);c=FF(c,d,a,b,x[k+6],S13,0xA8304613);b=FF(b,c,d,a,x[k+7],S14,0xFD469501);a=FF(a,b,c,d,x[k+8],S11,0x698098D8);d=FF(d,a,b,c,x[k+9],S12,0x8B44F7AF);c=FF(c,d,a,b,x[k+10],S13,0xFFFF5BB1);b=FF(b,c,d,a,x[k+11],S14,0x895CD7BE);a=FF(a,b,c,d,x[k+12],S11,0x6B901122);d=FF(d,a,b,c,x[k+13],S12,0xFD987193);c=FF(c,d,a,b,x[k+14],S13,0xA679438E);b=FF(b,c,d,a,x[k+15],S14,0x49B40821);a=GG(a,b,c,d,x[k+1],S21,0xF61E2562);d=GG(d,a,b,c,x[k+6],S22,0xC040B340);c=GG(c,d,a,b,x[k+11],S23,0x265E5A51);b=GG(b,c,d,a,x[k+0],S24,0xE9B6C7AA);a=GG(a,b,c,d,x[k+5],S21,0xD62F105D);d=GG(d,a,b,c,x[k+10],S22,0x2441453);c=GG(c,d,a,b,x[k+15],S23,0xD8A1E681);b=GG(b,c,d,a,x[k+4],S24,0xE7D3FBC8);a=GG(a,b,c,d,x[k+9],S21,0x21E1CDE6);d=GG(d,a,b,c,x[k+14],S22,0xC33707D6);c=GG(c,d,a,b,x[k+3],S23,0xF4D50D87);b=GG(b,c,d,a,x[k+8],S24,0x455A14ED);a=GG(a,b,c,d,x[k+13],S21,0xA9E3E905);d=GG(d,a,b,c,x[k+2],S22,0xFCEFA3F8);c=GG(c,d,a,b,x[k+7],S23,0x676F02D9);b=GG(b,c,d,a,x[k+12],S24,0x8D2A4C8A);a=HH(a,b,c,d,x[k+5],S31,0xFFFA3942);d=HH(d,a,b,c,x[k+8],S32,0x8771F681);c=HH(c,d,a,b,x[k+11],S33,0x6D9D6122);b=HH(b,c,d,a,x[k+14],S34,0xFDE5380C);a=HH(a,b,c,d,x[k+1],S31,0xA4BEEA44);d=HH(d,a,b,c,x[k+4],S32,0x4BDECFA9);c=HH(c,d,a,b,x[k+7],S33,0xF6BB4B60);b=HH(b,c,d,a,x[k+10],S34,0xBEBFBC70);a=HH(a,b,c,d,x[k+13],S31,0x289B7EC6);d=HH(d,a,b,c,x[k+0],S32,0xEAA127FA);c=HH(c,d,a,b,x[k+3],S33,0xD4EF3085);b=HH(b,c,d,a,x[k+6],S34,0x4881D05);a=HH(a,b,c,d,x[k+9],S31,0xD9D4D039);d=HH(d,a,b,c,x[k+12],S32,0xE6DB99E5);c=HH(c,d,a,b,x[k+15],S33,0x1FA27CF8);b=HH(b,c,d,a,x[k+2],S34,0xC4AC5665);a=II(a,b,c,d,x[k+0],S41,0xF4292244);d=II(d,a,b,c,x[k+7],S42,0x432AFF97);c=II(c,d,a,b,x[k+14],S43,0xAB9423A7);b=II(b,c,d,a,x[k+5],S44,0xFC93A039);a=II(a,b,c,d,x[k+12],S41,0x655B59C3);d=II(d,a,b,c,x[k+3],S42,0x8F0CCC92);c=II(c,d,a,b,x[k+10],S43,0xFFEFF47D);b=II(b,c,d,a,x[k+1],S44,0x85845DD1);a=II(a,b,c,d,x[k+8],S41,0x6FA87E4F);d=II(d,a,b,c,x[k+15],S42,0xFE2CE6E0);c=II(c,d,a,b,x[k+6],S43,0xA3014314);b=II(b,c,d,a,x[k+13],S44,0x4E0811A1);a=II(a,b,c,d,x[k+4],S41,0xF7537E82);d=II(d,a,b,c,x[k+11],S42,0xBD3AF235);c=II(c,d,a,b,x[k+2],S43,0x2AD7D2BB);b=II(b,c,d,a,x[k+9],S44,0xEB86D391);a=AddUnsigned(a,AA);b=AddUnsigned(b,BB);c=AddUnsigned(c,CC);d=AddUnsigned(d,DD)}var temp=WordToHex(a)+WordToHex(b)+WordToHex(c)+WordToHex(d);return temp.toLowerCase()}
</script>
</head>
<body>
<form method="post" id="login" style="padding:7px;margin:2px;background-color:#007700;border:#009900 double 3px;border-radius:5px;text-align:right;color:#ffffff;font-weight:bold;font-family:sans-serif;line-height:2em;">
	USERNAME: <input type="text" name="user" /><br />
	PASSWORD: <input type="password" name="password" onfocus="this.value=\'\';" onblur="if(this.value){this.value=MD5(this.value+\''.$_SESSION['salt'].'\');}" /><br />
	<input type="button" value="Log In" onclick="document.getElementById(\'login\').submit();" />
</form>
'.$wrong_password.'
</body>
</html>
';
	die();
}else{

	/*** PROCESSING ***/
	$message='';
	$target_dir='';
	$editor='';

	if($access[$_SESSION['user']][1]=='0'){ // ADMIN ONLY - FUNCTION

		if(isset($_FILES['fileToUpload']) && strlen($_FILES['fileToUpload']['name'])>0){
			$target_file=$target_dir.$dt_header.basename($_FILES['fileToUpload']['name']);
			$uploadOk=1;
			$imageFileType=strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

			if (file_exists($target_file)) {
				$message='File exists.';
				$uploadOk=0;
			}

			if ($_FILES['fileToUpload']['size']>$max_file_size) {
				$message='File is too large.';
				$uploadOk=0;
			}

			if(in_array($_FILES['fileToUpload']['type'],$valid_mimes)===false){
				$message='Invalid File Type.';
				$uploadOk=0;
			}

			if ($uploadOk!=0) {
				if (move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $target_file)) {
					$message='<em>'.htmlspecialchars( basename( $_FILES['fileToUpload']['name'])).'</em> uploaded!';
				} else {
					$message='Error uploading your file. Write protection?';
				}
			}
		}

		// create file
		if(isset($_POST['html_generate_fn']) && strlen($_POST['html_generate_fn']) && strlen($_POST['html_generate'])){
			file_put_contents($target_dir.$dt_header.basename($_POST['html_generate_fn']).'.html',stripslashes($_POST['html_generate']));
			$message=$dt_header.basename($_POST['html_generate_fn']).'.html created!';
		}else{
			if(isset($_POST['html_generate_fn']) && (!strlen($_POST['html_generate_fn']))){
				if(!isset($_FILES['fileToUpload'])){
					$message='Content AND Filename required';
				}
			}
		}

		// remove file
		if(isset($_GET['remove'])){
			if(file_exists($target_dir.basename($_GET['remove']))){
				unlink(	$target_dir.basename($_GET['remove']));
			}
			header('Location:'.parse_url($_SERVER['REQUEST_URI'])['path']);
			die();
		}

		// edit file
		$editor='';
		if(isset($_GET['edit'])){
			if(strpos(mime_content_type($_GET['edit']),'text')!==false){
				$content=file_get_contents($_GET['edit']);
				$warning='';
				if(strpos($content,'</text'.'area>')){
					$warning.='<small style="color:#990000;font-weight:bold;">NOTE: \'/textarea\' replaced with \'/text_area\'!</small><br />';
				}
				$editor.='
					<div style="padding:0 15px 15px 15px;width:95vw;margin:auto;">
						<form method="post" action="'.parse_url($_SERVER['REQUEST_URI'])['path'].'">
							'.$warning.'
							<textarea name="content" spellcheck="false" id="content" wrap="hard" style="width:100%;height:25vh;font-size:11px;resize:vertical;" oninput="document.getElementById(\'content_html\').innerHTML=this.value.replaceAll(\'</text'.'_area>\',\'</text'.'area>\');">'.str_replace('</text'.'area>','</text'.'_area>',$content).'</text'.'area>
							<div contenteditable="true" id="content_html" style="border:#99f solid 1px; width:100%;height:25vh;resize: vertical;overflow:auto;" onkeyup="document.getElementById(\'content\').value=this.innerHTML;">'.str_replace('</text'.'_area>','</text'.'area>',$content).'</div>
							<input type="hidden" name="update" value="'.$_GET['edit'].'" />
							<div style="display:flex;justify-content:space-between;font-size:11px;">
								<div>
									<input type="button" value="DISMISS" style="background-color:#000099;color:#ffffff;border-radius:15px;" onclick="document.location.href=\'?\';" />
									<input type="button" value="Toggle Wrap" style="background-color:#800;color:#fff;border-radius:15px;" onclick="if(document.getElementById(\'content\').getAttribute(\'wrap\')==\'hard\'){document.getElementById(\'content\').setAttribute(\'wrap\',\'off\');}else{document.getElementById(\'content\').setAttribute(\'wrap\',\'hard\');}">
									<input type="button" value="Break HTML" style="background-color:#800;color:#fff;border-radius:15px;" onclick="document.getElementById(\'content\').value=document.getElementById(\'content\').value.replace(/>/g,\'>\n\').replace(/\n\n/g,\'\n\');">
									<input type="button" value="Un-Break HTML" style="background-color:#800;color:#fff;border-radius:15px;" onclick="document.getElementById(\'content\').value=document.getElementById(\'content\').value.replace(/>\n/g,\'>\');">
									<textarea id="breaksearch" style="width:100px;height:25px;vertical-align:middle;" placeholder="[-break-]"></textarea>
									<input type="button" value="<= Break here" style="background-color:#800;color:#fff;border-radius:15px;" onclick="document.getElementById(\'content\').value=document.getElementById(\'content\').value.replaceAll(document.getElementById(\'breaksearch\').value,document.getElementById(\'breaksearch\').value+String.fromCharCode(10));">
									<input type="button" value="<= Un-Break here" style="background-color:#800;color:#fff;border-radius:15px;" onclick="document.getElementById(\'content\').value=document.getElementById(\'content\').value.replaceAll(document.getElementById(\'breaksearch\').value+String.fromCharCode(10),document.getElementById(\'breaksearch\').value);">
									<input type="text" id="search" style="width:150px;" oninput="offset=0;" placeholder="[-find-]"><input type="button"  style="background-color:#009900;color:#ffffff;border-radius:15px;" value="find in SRC" onclick="find();" /><br />
								</div>
								<div><input type="submit" value="UPDATE" style="background-color:#990000;color:#ffffff;border-radius:15px;" /></div>
							</div>
						</form>
						<hr />
					</div>';
			}else{
				$message='CAN\'T EDIT - NOT A TEXT FILE!';
			}
		}

		// update File
		if(isset($_POST['update']) && isset($_POST['content'])){

			// clean-up Word and Editor Mess -  s - smart quotes - smart dashes
			$str=str_replace(' ',' ',preg_replace('~\\x{00a0}~siu',' ',preg_replace('/\\s+/',' ',$_POST['content'])));
			$str=preg_replace('/[\x{201C}\x{201D}\x{201E}\x{2033}]/u', '"', preg_replace('/[\x{2018}\x{2019}\x{201A}\x{2032}]/u', "'", $str));
			$str=str_replace(array('–','—',chr(150),chr(151)),array('-','-','-','-'),$str);
			$str=str_replace('</text_area>','</textarea>',$str);

			$fh=fopen($_POST['update'],'w');
			if($fh){
				fwrite($fh,$str);
				fclose($fh);
				$message='FILE UPDATED';
			} else {
				$message='Can\'t update file! Write protection?';
			}
		}
	}

	echo'
	<!DOCTYPE html>
	<html lang="en-US">
		<head>
			<meta charset="UTF-8" />
			<meta name="viewport" content="width=device-width" />
			<title>'.$page_title.'</title>
			'.$fav_icon.'
			<style>
				body{
					margin:0;
					padding:15px;
					font-family:sans-serif;
				}
				input{
					vertical-align:middle;
					font-family:monospace;
					font-size:10px;
				}
				textarea{
					vertical-align:middle;
					font-family:monospace;
					font-size:10px;
				}
				a{
					text-decoration:none;
				}
			</style>
		</head>
		<body>
		<script>
		var offset=0;
		function msg(){
			document.getElementById(\'message\').style.backgroundColor=\'#990000\';
			document.getElementById(\'message\').innerHTML=\'COPIED!\';
			setTimeout(\'document.getElementById(\\\'message\\\').style.backgroundColor=\\\'#009900\\\';document.getElementById(\\\'message\\\').innerHTML=\\\'-ready-\\\';\',1000);
		}

		function showPreview(status){
			all_items=document.getElementsByClassName(\'fm_preview\');
			for(x=0;x<all_items.length;x++){
				if(status){
					all_items[x].style.display=\'inline\';
				}else{
					all_items[x].style.display=\'none\';
				}
			}
		}

		function searchThis(term){
			all_items=document.getElementsByClassName(\'fm_filename\');
			for(x=0;x<all_items.length;x++){
				if(all_items[x].value.indexOf(term)!=-1){
					all_items[x].parentElement.parentElement.style.display=\'flex\';
				}else{
					all_items[x].parentElement.parentElement.style.display=\'none\';
				}
			}
		}

		function cleanUp(){
			content=document.getElementById(\'visual\').innerHTML;
			content=content.replace(/(<p([^>]+)>)/ig,\'<p>\');
			content=content.replace(/(<div([^>]+)>)/ig,\'<div>\');
			content=content.replace(/(<span([^>]+)>)/ig,\'<span>\');
			content=content.replace(/(<font([^>]+)>)/ig,\'<font>\').replace(/(<\/font>)/ig,\'<font>\');
			content=content.replace(/(<strong([^>]+)>)/ig,\'<strong>\');
			content=content.replace(/(<em([^>]+)>)/ig,\'<em>\');
			content=content.replace(/(<sup([^>]+)>)/ig,\'<sup>\');
			content=content.replace(/(<sub([^>]+)>)/ig,\'<sub>\');
			content=content.replace(/(<li([^>]+)>)/ig,\'<li>\');
			content=content.replace(/(<ul([^>]+)>)/ig,\'<ul>\');
			content=content.replace(/(<ol([^>]+)>)/ig,\'<ol>\');
			content=content.replace(/(<i([^>]+)>)/ig,\'<i>\');
			content=content.replace(/(<b ([^>]+)>)/ig,\'<b>\');
			content=content.replace(/(<u([^>]+)>)/ig,\'<u>\');
			content=content.replace(/(<br([^>]+)>)/ig,\'<br />\');
			content=content.replace(/(style="(.*?)")/ig,\'\');
			content=content.replace(/(class="(.*?)")/ig,\'\');
			content=content.replace(/(<\/b><b>)/ig,\'\');
			content=content.replace(/(<\/i><i>)/ig,\'\');
			content=content.replace(/(<\/strong><strong>)/ig,\'\');
			content=content.replace(/(<\/em><em>)/ig,\'\');
			content=content.replace(/(<\/sub><sub>)/ig,\'\');
			content=content.replace(/(<\/sup><sup>)/ig,\'\');
			content=content.replace(/(<small([^>]+)>)/ig,\'<br />\');
			content=content.replace(/(<li><br>)/ig,\'<li>\');
			document.getElementById(\'visual\').innerHTML=content;
			document.getElementById(\'source\').value=document.getElementById(\'visual\').innerHTML;
			removeSmall();
			removeSpan();
			removeU();
		}
		function removeSmall(){
			content=document.getElementById(\'visual\').innerHTML;
			content=content.replace(/(<smal([^>]+)>)/ig,\'\');
			content=content.replace(/(<\/smal([^>]+)>)/ig,\'\');document.getElementById(\'visual\').innerHTML=content;document.getElementById(\'source\').value=document.getElementById(\'visual\').innerHTML;
		}
		function removeU(){
			content=document.getElementById(\'visual\').innerHTML;
			content=content.replace(/(<u>)/ig,\'\');
			content=content.replace(/(<u([^>]+)>)/ig,\'\');
			content=content.replace(/(<\/u>)/ig,\'\');
			document.getElementById(\'visual\').innerHTML=content;
			document.getElementById(\'source\').value=document.getElementById(\'visual\').innerHTML;
		}
		function removeSpan(){
			content=document.getElementById(\'visual\').innerHTML;
			content=content.replace(/(<spa([^>]+)>)/ig,\'\');
			content=content.replace(/(<\/spa([^>]+)>)/ig,\'\');
			document.getElementById(\'visual\').innerHTML=content;
			document.getElementById(\'source\').value=document.getElementById(\'visual\').innerHTML;
		}
		document.getElementById(\'font_resize\').value=parseInt(window.getComputedStyle(document.getElementById(\'visual\'), null).getPropertyValue(\'font-size\'));

		function find(){
			if(document.getElementById(\'content\').value.toLowerCase().indexOf(document.getElementById(\'search\').value.toLowerCase(),offset)==-1){offset=0;}
			var start=document.getElementById(\'content\').value.toLowerCase().indexOf(document.getElementById(\'search\').value.toLowerCase(),offset);
			var end=start+document.getElementById(\'search\').value.length;
			const fullText=document.getElementById(\'content\').value;
			document.getElementById(\'content\').focus();
			document.getElementById(\'content\').value=fullText.substring(0,end);
			var scrollHeight=document.getElementById(\'content\').scrollHeight;
			document.getElementById(\'content\').value=fullText;
			document.getElementById(\'content\').scrollTop=scrollHeight-40;
			document.getElementById(\'content\').setSelectionRange(start,end);
			offset=end;
		}

		</script>
	';
	if($access[$_SESSION['user']][1]=='0'){ // ADMIN ONLY - FUNCTION
		echo'
			<hr />
			<div style="font-size:12px;text-align:center;">
				<form method="post" enctype="multipart/form-data">
					<input type="file" name="fileToUpload" id="fileToUpload" style="display:none;">
					<label for="fileToUpload"><strong>Select File:</strong> <img style="max-width:100%;vertical-align:middle;cursor:pointer" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAAXNSR0IArs4c6QAAAmpJREFUSEtj/P///38GGgLG4WnBh3evGD59eM3AwIg/7ASFJRh4+YTxKsIIorevnzF0VUcyXL10iGDMmFh6MJQ2LWfg5hXAqRbDgtvXTzNkx5oz1HevZZCVV8NryepF7Qyx6S0MYpIKhC2Y2pHBcPncAYa/f38z3L79kEFRSZGBi4sdp0YNHQsGdg5uhoDIQsIWPHt8m6G7NpKhrmczw5vXTxhSwy0ZgiLTGERExVEsUFDWYbByDIaLzerLZ2BkZGKQkVdj8AzKxOoYcBCdObaNobHIm2HRlmdwC5r71zDIK6qiaOLi4WcQEZNBscDUxoehucSPITGni8E3LBfDEpwWzF59noGdlZmBgQF3PgTFgZNXPMOPb18Yzp3cyeAbCrGAi0eQQURMCszGaQEoiHZtmMnAyPiPYGpCVgAqFwxN/RhKW+Yz8AkIYbegIN6MgeEfE8P0VZdIMhyk+OOH1wz1BV4MtT2bGAzNXLBbUJRozjB5yQUGBRU9ki24evEkw4Ht8xmyK2bgDqKFU6sYSpqWMggIiZFsQYyXOkNeVQ+DmY0vdgvK0m0YXHwSGcITa0g2HKQhzluKYdHWZ3C9KJHcPv0Aw7xJpQx980+RZXhRohkDNxc3Q/PU/dgtYGZiYkgvm87gGZBGsgVXLxwCZ9YFm5+i6EXxAUhm04n/hApRrJavnN/CICWrymDrEo5pAUgEVBbt2DCTYeqyKyS7/umjWwxTO9IZWqftY5BX0sFuwekjWxi6aiMZfnz/QrIFkSl1DDoG9gx6Jk7YiwqY6NNHNxn+/vlDsgVySlqgQgGrvmFaJ5McRng0AADVPUjIR9wMUQAAAABJRU5ErkJggg==" /></label> then
					<input type="submit" value="UPLOAD" name="submit" style="vertical-align:middle;background-color:#333333;color:#ffffff;border-radius:15px;"> - OR -
					<div id="visual" contenteditable="true" style="width:30%;height:100px;border:#000 solid 1px; display:inline-block; overflow:auto; font-size:initial; font-family:initial; vertical-align:middle; resize:both;text-align:initial;background-image: url(\'data:image/jpeg;base64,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\'); background-repeat: no-repeat; background-position: center;" onkeyup="document.getElementById(\'html_generate\').value=this.innerHTML;"></div>
					<div style="width:30%; text-align:initial; display:inline-block;vertical-align:middle;">
						<input type="text" name="html_generate_fn" placeholder="-HTML filename w/o .ext-" style="width:150px;" /><br /><br />
						<input type="hidden" name="html_generate" id="html_generate" />
						<input type="checkbox" id="font_face" oninput="if(document.getElementById(\'font_face\').checked){document.getElementById(\'visual\').style.fontFamily=\'sans-serif\';}else{document.getElementById(\'visual\').style.fontFamily=\'initial\';}">sans-serif<br />
						<input type="button" onclick="cleanUp();" value="CLEAN UP" style="background-color:#000099;color:#ffffff;border-radius:15px;">
						<input type="button" onclick="window.open(\'https://thomasix915.github.io/Tools/io_doc/index.html\');" value="HTML EDITOR" style="background-color:#009900;color:#ffffff;border-radius:15px;">
						<br /><br />
						<input type="submit" value="<= Create HTML File" style="background-color:#000000;color:#ffffff;border-radius:15px;"></div>
				</form>
				<hr />
			</div>
		';
	}
	if(!$editor){
		echo'
			<div style="display:flex;justify-content:space-between;flex-wrap:wrap;padding:5px;">
				<div style="font-size:18px;font-weight:bold;">LIST OF FILES - copy fully qualified URL with double-click</div>
				<div style="font-size:12px;font-weight:bold;"><input type="checkbox" onclick="if(this.checked){showPreview(1);}else{showPreview(0);}" />VIEW IMGS</div>
				<div><input type="text" placeholder="SEARCH" oninput="searchThis(this.value);" style="font-size:12px;width:25vw;" /></div>
				<div><input type="button" style="background-color:#990000;color:#ffffff;border-radius:15px;" value="LOG OUT" onclick="document.location.href=\'?exit\';" /></div>
			</div>
		';
	}else{
		echo $editor;
	}

	if($message){
		echo'
			<div style="text-align:center;background-color:#990000;color:#ffffff;border-radius:25px; padding:5px; margin-bottom:5px;">'.$message.'</div>
			<br />
		';
	}
	$all=scandir('.');
	if(count($all)>3){
		array_shift($all);
		array_shift($all);
		rsort($all);
		echo'
			<div id="message" style="text-align:center;background-color:#009900;color:#ffffff;border-radius:25px; padding:5px; margin-bottom:5px;">-ready-</div>
			<br />
		';
		for($x=0;$x<count($all);$x++){
			$dont_show=['index.php','edit.php','handler.php', 'sfm.php'];
			if(!in_array($all[$x], $dont_show)){
				echo'
					<div style="display:flex;justify-content:center;flex-wrap:wrap;">
				';
				if(strpos(mime_content_type($all[$x]),'text')!==false){
					$edit='<input type="button" value="[E]" title="edit...!" onclick="document.location.href=\'?edit='.$all[$x].'\';" style="background-color:#000099;color:#ffffff;border-radius:15px;" />';
				}else{
					$edit='<input type="button" value="---" style="visibility:hidden;" />';
				}

				if($access[$_SESSION['user']][1]=='0'){ // ADMIN ONLY - FUNCTION
					echo'
						<div>
							'.$edit.'
						';
					if(!is_dir($all[$x])){
						echo'	
							<input type="button" value="-X-" title="remove...!" onclick="if(confirm(\'REMOVE THIS FILE?\n\n'.$all[$x].'\n\')){document.location.href=\'?remove='.$all[$x].'\';}" style="background-color:#990000;color:#ffffff;border-radius:15px;" />
						';
					}else{
						echo'				
							<input type="button" value="DIR" style="background-color:#000000;color:#ffffff;border-radius:15px;" />
						';
					}
					echo'
							<input type="button" value="<o>" title="look...!" onclick="window.open(\''.$all[$x].'\');" style="background-color:#009900;color:#ffffff;border-radius:15px;" />
						</div>
						<div class="fm_preview" style="display:none;height:50px;width:100px;padding:0 5px;overflow:auto;">
					';
				}
				if((strpos(mime_content_type($all[$x]),'/jpeg')!==false) || (strpos(mime_content_type($all[$x]),'/png')!==false) || (strpos(mime_content_type($all[$x]),'/gif')!==false) || (strpos(mime_content_type($all[$x]),'/webp')!==false)){
					echo '<img src="'.parse_url($_SERVER['REQUEST_URI'])['path'].$all[$x].'" style="width:100px;" />';
				}
				echo'
					</div>
					<div>
						 <input class="fm_filename" type="text" style="width:50vw;" value="'.$all[$x].'" ondblclick="hold=this.value;this.value=window.location.href.split(\'/\').toSpliced(-1, 1).join(\'/\')+\'/\'+hold;this.select();document.execCommand(\'copy\');msg();this.value=hold;" /> 
					</div>
				</div>
				';
			}
		}
	}else{
		echo'<div id="message" style="text-align:center;background-color:#990000;color:#ffffff;border-radius:25px; padding:5px; margin-bottom:5px;">---[noth\'n here...]---</div>';
	}
}
?>
</body>
</html>
