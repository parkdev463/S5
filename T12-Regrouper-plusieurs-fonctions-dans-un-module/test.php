<?php
require_once'fonctions.php';
$articles= get_derniers_articles();
$categories=get_categories();

echo "Article Trouvee". count($articles)  ."\n";  
echo "Categories Trouvee". count($categories);