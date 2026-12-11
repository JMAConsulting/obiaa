<?php

acfe_register_form(array(
    'name' => 'update-business',
    'title' => 'Update Business',
    'active' => true,
    'field_groups' => array(
        'group_689381532632e',
    ),
    'settings' => array(
        'location' => false,
        'honeypot' => true,
        'kses' => true,
        'uploader' => 'default',
    ),
    'attributes' => array(
        'form' => array(
            'element' => 'form',
            'class' => '',
            'id' => '',
        ),
        'fields' => array(
            'element' => 'div',
            'wrapper_class' => '',
            'class' => '',
            'label' => 'top',
            'instruction' => 'label',
        ),
        'submit' => array(
            'value' => 'Submit',
            'button' => '<input type="submit" class="acf-button button button-primary button-large" value="%s" />',
            'spinner' => '<span class="acf-spinner"></span>',
        ),
    ),
    'validation' => array(
        'hide_error' => false,
        'hide_revalidation' => false,
        'hide_unload' => false,
        'errors_position' => 'above',
        'errors_class' => '',
        'messages' => array(
            'failure' => 'Validation failed',
            'success' => 'Validation successful',
            'error' => '1 field requires attention',
            'errors' => '%d fields require attention',
        ),
    ),
    'success' => array(
        'hide_form' => true,
        'scroll' => true,
        'message' => 'Form updated',
        'wrapper' => '<div id="message" class="updated">%s</div>',
    ),
    'actions' => array(
        array(
            'action' => 'custom',
            'name' => 'update-contact-detail',
        ),
        array(
            'action' => 'email',
            'name' => 'send-bia-email',
            'email' => array(
                'from' => '',
                'to' => '',
                'reply_to' => '',
                'cc' => '',
                'bcc' => '',
                'subject' => 'Updated Business Details',
                'content' => '{field:first_name} {field:last_name} has updated details for {field:organization_name}

Summary:

{fields}',
                'html' => false,
                'shortcode' => false,
            ),
            'attachments' => array(),
        ),
        array(
            'action' => 'email',
            'name' => 'send-thank-you-email',
            'email' => array(
                'from' => '',
                'to' => '', // set by add_business_thank_you_email_argument()
                'reply_to' => '',
                'cc' => '',
                'bcc' => '',
                'subject' => 'Thank you for updating your business details',
                'content' => 'Hi {field:first_name},

Thank you for taking the time to update the details for {field:organization_name}. Our team will review the changes and will be in touch if we have any questions.

Regards,
[bia_name]',
                'html' => false,
                'shortcode' => false,
            ),
            'attachments' => array(),
        ),
    ),
    'render' => '',
));

error_log('acf-add-business: registered form update-business');
