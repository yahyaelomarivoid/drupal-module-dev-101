<?php

namespace Drupal\rsvp\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Access\AccessResult;
use Drupal\Core\Session\AccountInterface;
use Drupal\rsvp\Form\RSVPForm;

/**
 * Provides a block to display the RSVP form.
 *
 * @Block(id = "rsvp_block", admin_label = @Translation("RSVP Form"))
 */
class RSVPBlock extends BlockBase
{
    /**
     * {@inheritdoc}
     */
    public function build()
    {
        return \Drupal::formBuilder()->getForm(RSVPForm::class);
    }

    /**
     * {@inheritdoc}
     */
    public function blockAccess(AccountInterface $account)
    {
        $node = \Drupal::routeMatch()->getParameter('node');
        if (!is_null($node)) {
            return AccessResult::allowedIfHasPermission($account, 'view rsvp');
        }
        return AccessResult::forbidden();
    }
}
