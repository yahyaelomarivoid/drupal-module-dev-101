<?php

namespace Drupal\rsvp\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

class RSVPForm extends FormBase
{

    /**
     * {@inheritdoc}
     */
    public function getFormId()
    {
        return 'rsvp_form_email';
    }
    /**
     * {@inheritdoc}
     */
    public function buildForm(array $form, FormStateInterface $form_state)
    {
        $node = \Drupal::routeMatch()->getParameter('node');
        if (!is_null($node)) {
            $nid = $node->id();
        } else {
            $nid = 0;
        }

        $form['name'] = [
            '#type' => 'textfield',
            '#title' => $this->t('Name'),
            '#required' => TRUE,
        ];
        $form['email'] = [
            '#type' => 'email',
            '#title' => $this->t('Email'),
            '#required' => TRUE,
        ];
        $form['submit'] = [
            '#type' => 'submit',
            '#value' => $this->t('Submit'),
        ];
        $form['nid'] = [
            '#type' => 'hidden',
            '#value' => $nid,
        ];
        return $form;
    }
    /**
     * {@inheritdoc}
     */
    public function submitForm(array &$form, FormStateInterface $form_state)
    {
        // $name = $form_state->getValue('name');
        // $email = $form_state->getValue('email');
        // $nid = $form_state->getValue('nid');
        // \Drupal::messenger()->addMessage($this->t('Name: @name, Email: @email, NID: @nid', [
        //     '@name' => $name,
        //     '@email' => $email,
        //     '@nid' => $nid,
        // ]));

        try {
            $uid = \Drupal::currentUser()->id(); //returns a proxy not the real user object
            $name = $form_state->getValue('name');
            $email = $form_state->getValue('email');
            $nid = $form_state->getValue('nid');
            $connection = \Drupal::database();
            $query = $connection->insert('rsvp');
            $query->fields([
                'uid',
                'nid',
                'rsvp_name',
                'rsvp_email'
            ]);
            $query->values([
                $uid,
                $nid,
                $name,
                $email,
            ]);
            $query->execute();

            \Drupal::messenger()
                ->addMessage($this->t('rsvp saved successfully'));
        } catch (\Exception $e) {
            \Drupal::messenger()
                ->addError($this->t('Error saving rsvp: @error', ['@error' => $e->getMessage()]));
        }
    }
}