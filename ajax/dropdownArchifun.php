<?php
/*
 -------------------------------------------------------------------------
 Archifun plugin for GLPI
 Copyright (C) 2009-2018 by Eric Feron.
 -------------------------------------------------------------------------

 LICENSE
      
 This file is part of Archifun.

 Archifun is free software; you can redistribute it and/or modify
 it under the terms of the GNU General Public License as published by
 the Free Software Foundation; either version 2 of the License, or
 at your option any later version.

 Archifun is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 GNU General Public License for more details.

 You should have received a copy of the GNU General Public License
 along with Archifun. If not, see <http://www.gnu.org/licenses/>.
 --------------------------------------------------------------------------
 */

// Legacy bootstrap when not loaded via the GLPI front controller.
if (!defined('GLPI_ROOT')) {
   include dirname(__DIR__, 3) . '/inc/includes.php';
}

global $DB, $CFG_GLPI;

header("Content-Type: text/html; charset=UTF-8");
Html::header_nocache();

Session::checkCentralAccess();

// Make a select box
$used = [];

// Clean used array
if (isset($_POST['used']) && is_array($_POST['used']) && (count($_POST['used']) > 0)) {
   $iterator = $DB->request([
      'SELECT' => 'id',
      'FROM'   => 'glpi_plugin_archifun_funcareas',
      'WHERE'  => [
         'id' => $_POST['used'],
      ],
   ]);

   foreach ($iterator as $data) {
      $used[$data['id']] = $data['id'];
   }
}

Dropdown::show('PluginArchifunFuncarea',
               ['name'   => $_POST['myname'],
                'used'   => $used,
                'width'  => '50%',
                'entity' => $_POST['entity'],
                'rand'   => $_POST['rand'],
               ]);
