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

// Avoid deprecated front/dropdown.common.form.php (same buffer issue as the list).
if (!defined('GLPI_ROOT')) {
   include dirname(__DIR__, 3) . '/inc/includes.php';
}

$dropdown = new PluginArchifunFuncarea_Itemrole();

if (isset($_POST['add'])) {
   $dropdown->check(-1, CREATE, $_POST);
   $newID = $dropdown->add($_POST);
   if ($newID && ($_SESSION['glpibackcreated'] ?? false)) {
      Html::redirect($dropdown->getFormURL() . '?id=' . $newID);
   }
   Html::back();
} else if (isset($_POST['update'])) {
   $dropdown->check($_POST['id'], UPDATE);
   $dropdown->update($_POST);
   Html::back();
} else if (isset($_POST['purge'])) {
   $dropdown->check($_POST['id'], PURGE);
   $dropdown->delete($_POST, 1);
   $dropdown->redirectToList();
} else if (isset($_POST['delete'])) {
   $dropdown->check($_POST['id'], DELETE);
   $dropdown->delete($_POST);
   $dropdown->redirectToList();
} else if (isset($_POST['restore'])) {
   $dropdown->check($_POST['id'], DELETE);
   $dropdown->restore($_POST);
   Html::back();
} else {
   $id = (int) ($_GET['id'] ?? 0);
   $dropdown->check(($id > 0) ? $id : -1, ($id > 0) ? READ : CREATE);
   Html::header(
      PluginArchifunFuncarea_Itemrole::getTypeName(1),
      '',
      'config',
      'commondropdown',
      'PluginArchifunFuncarea_Itemrole'
   );
   $dropdown->display(['id' => $id]);
   Html::footer();
}
