<?php
/**
 * Règles du plugin SharePoint Infos vérifiées sur un vrai GLPI (base jetable de la CI, plugin installé et activé).
 *
 *  - bouton « Voir sur SharePoint » : adresse échappée, nom de l'entité encodé, pas de bouton sans lien ;
 *  - apostrophes doublées dans les filtres envoyés à Microsoft Graph (nom de la liste, nom de l'entité) ;
 *  - chaque crochet de setup.php vise une méthode qui existe ;
 *  - secret de l'application masqué dans le formulaire, aucun vrai nom d'hôte SharePoint dans les exemples ;
 *  - lien du plugin vers la documentation, borne de GLPI dans la série de la branche, messages au vouvoiement.
 *
 * Aucun appel réseau : la classe Graph est interrogée par une sous-classe qui note les adresses au lieu de les appeler.
 *
 * Usage : php test_regles.php <dossier GLPI>
 */

$glpi = rtrim($argv[1], '/');
chdir($glpi);
require "$glpi/vendor/autoload.php";
$kernel = new \Glpi\Kernel\Kernel();
$kernel->boot();

$failures = 0;
$check = static function (string $label, bool $ok, string $detail = '') use (&$failures): void {
    echo ($ok ? 'OK   ' : 'FAIL ') . $label . ($ok || $detail === '' ? '' : " — $detail") . "\n";
    if (!$ok) {
        $failures++;
    }
};
$plugin = "$glpi/plugins/sharepointinfos";

// --- Bouton « Voir sur SharePoint » -----------------------------------------------------------------------------
$ticket = (string) file_get_contents("$plugin/inc/ticket.class.php");
$check('bouton : nom de l\'entité encodé dans l\'adresse', str_contains($ticket, 'rawurlencode($entityName)'));
$check('bouton : adresse échappée', str_contains($ticket, '$escape($href)'));
$check('bouton : plus d\'adresse construite sans échappement', !str_contains($ticket, "'?q=' . \$entityName"));
$check('bouton : absent tant que le lien n\'est pas renseigné', str_contains($ticket, "if (\$link !== '')"));

// --- Filtres envoyés à Microsoft Graph ----------------------------------------------------------------------------
require_once "$plugin/front/SharePointGraph.php";
$probe = new class extends PluginSharepointinfosSharepoint {
    public array $urls = [];

    public function __construct()
    {
        // Pas de configuration lue : ni base, ni réseau.
    }

    protected function http_get_json(string $url, array $headers = []): array
    {
        $this->urls[] = $url;
        return ['body' => '{"value":[]}', 'info' => []];
    }

    public function listFilter(string $name): string
    {
        $this->urls = [];
        $this->resolveListByDisplayName('jeton', 'site', $name);
        return rawurldecode($this->urls[0] ?? '');
    }

    public function itemFilter(string $value): string
    {
        return (string) $this->buildFilter($value, 'any', []);
    }
};
$list = $probe->listFilter("Clients d'Alsace");
$check('liste : apostrophe doublée dans le filtre', str_contains($list, "displayName eq 'Clients d''Alsace'"), $list);
$item = $probe->itemFilter("L'Atelier");
$check('entité : apostrophe doublée dans le filtre', str_contains($item, "eq 'L''Atelier'") && !str_contains($item, "eq 'L'Atelier'"), $item);

// --- Crochets de setup.php ----------------------------------------------------------------------------------------
$setup = (string) file_get_contents("$plugin/setup.php");
preg_match_all("/\\[\\s*'?(PluginSharepointinfos(\\w+))'?(?:::class)?\\s*,\\s*'(\\w+)'\\s*\\]/", $setup, $hooks, PREG_SET_ORDER);
$check('crochets : au moins un crochet trouvé', count($hooks) > 0);
foreach ($hooks as [, $class, $suffix, $method]) {
    $source = (string) @file_get_contents("$plugin/inc/" . strtolower($suffix) . '.class.php');
    $check("crochets : $class::$method existe", preg_match('/function\s+' . preg_quote($method, '/') . '\s*\(/', $source) === 1);
}
$check('setup : lien vers la documentation', str_contains($setup, "'homepage'       => 'https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/sharepointinfos/src/branch/GLPI_11/docs/index.md'"));
preg_match('/PLUGIN_SHAREPOINTINFOS_MIN_GLPI",\s*"(\d+)\./', $setup, $m);
$major = (int) explode('.', GLPI_VERSION)[0];
$check('setup : version minimale de GLPI dans la série de la branche', isset($m[1]) && (int) $m[1] === $major,
    ($m[1] ?? '?') . ' / GLPI ' . GLPI_VERSION);

// --- Formulaire de configuration ---------------------------------------------------------------------------------
$config = (string) file_get_contents("$plugin/inc/config.class.php");
$check('configuration : secret masqué', preg_match("/Html::input\\('ClientSecret', \\[[^\\]]*'type' => 'password'/", $config) === 1);
$needle = 'globalinfo' . '763';
$found = [];
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($plugin, FilesystemIterator::SKIP_DOTS));
foreach ($files as $file) {
    $path = str_replace('\\', '/', $file->getPathname());
    if (str_contains($path, '/.git/') || str_contains($path, '/.github/') || !preg_match('/\.(php|md|js|twig|yml)$/', $path)) {
        continue;
    }
    if (str_contains((string) file_get_contents($path), $needle)) {
        $found[] = substr($path, strlen($plugin) + 1);
    }
}
$check('exemples : aucun vrai nom d\'hôte SharePoint', $found === [], implode(', ', $found));

// --- Messages du test de connexion -------------------------------------------------------------------------------
$graph = (string) file_get_contents("$plugin/front/SharePointGraph.php");
$check('messages : vouvoiement', !str_contains($graph, '(vérifie '));

echo $failures === 0 ? "\nToutes les règles sont respectées.\n" : "\n$failures règle(s) en échec.\n";
exit($failures === 0 ? 0 : 1);
