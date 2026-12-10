<?php

if (!defined('GLPI_ROOT')) {
   die("Sorry. You can't access directly to this file");
}

class PluginSharepointinfosConfig extends CommonDBTM
{
   static private $_instance = null;

   function __construct()
   {
      global $DB;

      if ($DB->tableExists($this->getTable())) {
         $this->getFromDB(1);
      }
   }

   static function getTypeName($nb = 0)
   {
      // Texte simple : GLPI l'échappe dans ses messages (« Élément modifié : … ») ; l'icône est dans l'onglet.
      return __('SharePoint Infos', 'sharepointinfos');
   }

   static function getInstance()
   {
      if (!isset(self::$_instance)) {
         self::$_instance = new self();
         if (!self::$_instance->getFromDB(1)) {
            self::$_instance->getEmpty();
         }
      }
      return self::$_instance;
   }

   static function showConfigForm(){ //formulaire de configuration du plugin
      global $DB;
      $config = new self();
      $config->getFromDB(1);
      require_once PLUGIN_SHAREPOINTINFOS_DIR.'/front/SharePointGraph.php';

      $sharepoint = new PluginSharepointinfosSharepoint();
      $values = [];
      $notices = [];
      foreach (['TenantID', 'ClientID', 'Hostname', 'SitePath', 'ListDisplayName', 'Link', 'ClientSecret'] as $name) {
         if ($name !== 'ClientSecret') {
            $values[$name] = $config->$name();
         }
         $notices[$name] = PluginSharepointinfosCrypto::unreadableNotice($config->fields[$name] ?? '');
      }

      \Glpi\Application\View\TemplateRenderer::getInstance()->display('@sharepointinfos/config.html.twig', [
         'action' => $config->getFormURL(),
         'id' => $config->getID(),
         'values' => $values,
         'notices' => $notices,
         'has_secret' => (string)($config->fields['ClientSecret'] ?? '') !== '',
         'helps' => [
            'SitePath' => __('Copiez le chemin du site depuis son URL.', 'sharepointinfos'),
            'ListDisplayName' => __('Reprenez le nom exact affiché dans SharePoint, casse comprise.', 'sharepointinfos'),
            'Link' => __('Le bouton « Voir sur SharePoint » ajoute le nom de l’entité à cette adresse.', 'sharepointinfos'),
         ],
         'placeholders' => [
            'Hostname' => 'exemple.sharepoint.com',
            'SitePath' => '/sites/clients',
            'ListDisplayName' => 'Liste techno',
            'Link' => 'https://exemple.sharepoint.com/sites/clients/Lists/Clients/AllItems.aspx',
         ],
         'status' => $sharepoint->checkSharePointAccess(),
         'status_fields' => [
            'accessToken' => __("Token d'accès", 'sharepointinfos'),
            'siteID' => __('Site ID', 'sharepointinfos'),
            'listAccess' => __('Accès à la Liste SharePoint', 'sharepointinfos'),
            'graphQuery' => __('Microsoft Graph Query', 'sharepointinfos'),
         ],
         'csrf_token' => Session::getNewCSRFToken(true),
      ]);
      return false;
   }

   // --- Counter Invoice ---
   // Fonctions pour les champs SharePoint (cryptés)
   function TenantID()        { return PluginSharepointinfosCrypto::decrypt($this->fields['TenantID']      ?? ''); }
   function ClientID()        { return PluginSharepointinfosCrypto::decrypt($this->fields['ClientID']      ?? ''); }
   function ClientSecret()    { return PluginSharepointinfosCrypto::decrypt($this->fields['ClientSecret']  ?? ''); }
   function Hostname()        { return PluginSharepointinfosCrypto::decrypt($this->fields['Hostname']      ?? ''); }
   function SitePath()        { return PluginSharepointinfosCrypto::decrypt($this->fields['SitePath']      ?? ''); }
   function ListDisplayName() { return PluginSharepointinfosCrypto::decrypt($this->fields['ListDisplayName']      ?? ''); }
   function Link() { return PluginSharepointinfosCrypto::decrypt($this->fields['Link']      ?? ''); }

   function getTabNameForItem(CommonGLPI $item, $withtemplate = 0)
   {
      if ($item->getType() == 'Config') {
         return __('<span class="d-flex align-items-center"><i class="fa-solid fa-share-alt me-2"></i>SharePoint Infos</span>', "sharepointinfos");
      }
      return '';
   }

   static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0)
   {

      if ($item->getType() == 'Config') {
         self::showConfigForm();
      }
      return true;
   }

   function decryptData($data) {
      return PluginSharepointinfosCrypto::decrypt((string)$data);
   }

   /**
    * Secrets réécrits au format de GLPIKey (clé de GLPI). Une valeur illisible n'est pas touchée : elle est
    * signalée dans le journal du plugin et dans le formulaire, et une clé restaurée pourra encore la lire.
    */
   private static function migrateEncryptedFields(Migration $migration): void
   {
      global $DB;

      $table = self::getTable();
      if (!$DB->tableExists($table)) {
         return;
      }

      $fields = array_values(array_filter(
         ['TenantID', 'ClientID', 'ClientSecret', 'Hostname', 'SitePath', 'ListDisplayName', 'Link'],
         static fn(string $field): bool => $DB->fieldExists($table, $field, false)
      ));
      if ($fields === []) {
         return;
      }

      $row = $DB->request([
         'SELECT' => array_merge(['id'], $fields),
         'FROM'   => $table,
         'WHERE'  => ['id' => 1],
         'LIMIT'  => 1,
      ])->current();
      if (!is_array($row)) {
         return;
      }

      $updates = [];
      foreach ($fields as $field) {
         $raw = (string)($row[$field] ?? '');
         $new = PluginSharepointinfosCrypto::upgrade($raw);
         if ($new === null) {
            Toolbox::logInFile('plugin-sharepointinfos', "Secret « $field » illisible (clé de chiffrement changée ou perdue) : à ressaisir dans la configuration du plugin.\n");
         } elseif ($new !== $raw) {
            $updates[$field] = $new;
         }
      }

      if ($updates !== []) {
         $DB->update($table, $updates, ['id' => (int)$row['id']]);
         $migration->displayMessage('Secrets du plugin rechiffrés avec la clé de GLPI');
      }
   }
  
   static function install(Migration $migration)
   {
      global $DB;

      $default_charset = DBConnection::getDefaultCharset();
      $default_collation = DBConnection::getDefaultCollation();
      $default_key_sign = DBConnection::getDefaultPrimaryKeySignOption();

      $table = self::getTable();
      $config = new self();

      if (!$DB->tableExists($table)) {

         $migration->displayMessage("Installing $table");

         // Créer la table de configuration avec uniquement les champs SharePoint
         $query = "CREATE TABLE IF NOT EXISTS $table (
                  `id` int {$default_key_sign} NOT NULL auto_increment,
                  `TenantID` TEXT NULL,
                  `ClientID` TEXT NULL,
                  `ClientSecret` TEXT NULL,
                  `Hostname` TEXT NULL,
                  `SitePath` TEXT NULL,
                  `ListDisplayName` TEXT NULL,
                  `Link` TEXT NULL,
                  PRIMARY KEY (`id`)
         ) ENGINE=InnoDB DEFAULT CHARSET={$default_charset} COLLATE={$default_collation} ROW_FORMAT=DYNAMIC;";
         $DB->doQuery($query) or die($DB->error());
         $config->add(['id' => 1,]);
      }

      self::migrateEncryptedFields($migration);
   }

   static function uninstall(Migration $migration)
   {
      global $DB;

      $table = self::getTable();
      if ($DB->TableExists($table)) {
         $migration->displayMessage("Uninstalling $table");
         $migration->dropTable($table);
      }
   }
}
