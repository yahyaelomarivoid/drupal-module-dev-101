<?php

/**
 * @file
 * Contains the settings form for the RSVP module.
 */

namespace Drupal\rsvp\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;


class RSVPSettingsForm extends ConfigFormBase
{
    /**
     * {@inheritdoc}      
     */
    public function getFormId()
    {
        return 'rsvp_settings_form';
    }


    /**
     * Get the config factory.
     */
    protected function getEditableConfigNames()
    {
        return ['rsvp.settings'];
    }
    /**
     * {@inheritdoc}
     */
    public function buildForm(array $form, FormStateInterface $form_state)
    {
        $types = array_map(function ($bundle_info) {
            return $bundle_info['label'];
        }, \Drupal::service('entity_type.bundle.info')->getBundleInfo('node'));

        $config = $this->config('rsvp.settings');
        $form['types'] = [
            '#type' => 'checkboxes',
            '#title' => $this->t('Node types'),
            '#default_value' => $config->get('allowed_types'),
            '#options' => $types,
            '#description' => $this->t('Select the node types for which RSVP is enabled.'),
        ];
        return parent::buildForm($form, $form_state);
    }
    /**
     * {@inheritdoc}
     */
    public function submitForm(array &$form, FormStateInterface $form_state)
    {
        $selected_allowed_type = array_filter($form_state->getValue('types'));
        sort($selected_allowed_type);

        $this->config('rsvp.settings')
            ->set('allowed_types', $selected_allowed_type)
            ->save();
        parent::submitForm($form, $form_state);
    }

}

