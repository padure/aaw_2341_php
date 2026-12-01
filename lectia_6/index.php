<?php declare(strict_types=1);
$dir = "imagini/galerie/";
if (is_dir($dir)) {
    // mkdir($dir . md5( date("y-m-d h:i:s") ));
}
# Citirea datelor dintr-un directoriu
// if ($handle = opendir($dir)) {
//     while (false !== $entry = readdir($handle)) {
//         if ($entry === '.' || $entry === '..') {
//             continue;
//         }
//         echo $entry . "<br>";
//     }
//     closedir($handle);
// }

# Stergerea unui directoriu
// if(is_dir("uploads")){
//     rmdir("uploads");
// }

// $dirs = scandir($dir);
// foreach($dirs as $rut){
//     if ($rut === '.' || $rut === '..') {
//         continue;
//     }
//     if(is_dir($dir . $rut)){
//         rmdir($dir . $rut);
//     }
// }

function deleteAll(string $dir): void
{
    if (is_dir($dir)) {
        $dirs = scandir($dir);
        if (is_dir($dir) && count($dirs) > 2) {
            foreach ($dirs as $rut) {
                if ($rut === '.' || $rut === '..') {
                    continue;
                }
                if (is_dir($dir . "/" . $rut)) {
                    deleteAll($dir . "/" . $rut);
                }
            }
        }
        rmdir($dir);
    }
}

deleteAll("imagini");
?>