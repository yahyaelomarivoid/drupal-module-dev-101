<?php

namespace Drupal\rsvp\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Database\Database;

class ControllerReport extends ControllerBase
{
    public function load()
    {
        try {
            $connection = Database::getConnection();
            $query = $connection->select('rsvp', 'r');
            $query->fields('r', ['rsvp_id', 'uid', 'nid', 'rsvp_name', 'rsvp_email']);
            $result = $query->execute();
            return $result;
        } catch (\Exception $e) {
            \Drupal::messenger()
                ->addError($this->t('Error loading rsvp: @error', ['@error' => $e->getMessage()]));
            return [];
        }
    }

    public function report()
    {
        $result = $this->load();
        $rows = [];
        foreach ($result as $row) {
            $rows[] = [
                'rsvp_id' => $row->rsvp_id,
                'uid' => $row->uid,
                'nid' => $row->nid,
                'rsvp_name' => $row->rsvp_name,
                'rsvp_email' => $row->rsvp_email,
            ];
        }
        $build['table'] = [
            '#type' => 'table',
            '#header' => ['RSVP ID', 'User ID', 'Node ID', 'Name', 'Email'],
            '#rows' => $rows,
        ];

        // Disable caching for this report.
        $build['#cache']['max-age'] = 0;

        return $build;
    }
}