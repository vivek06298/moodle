<?php
require_once('../../config.php');
require_once($CFG->dirroot . '/local/marketingtaskform/classes/form/task_form.php');

require_login();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/marketingtaskform/index.php'));
$PAGE->set_title('Marketing Task Form');
$PAGE->set_heading('Marketing Task Submission');
$PAGE->requires->css(new moodle_url('/local/marketingtaskform/styles.css'));

$form = new \local_marketingtaskform\form\task_form();

if ($form->is_cancelled()) {
    redirect(new moodle_url('/'));
} else if ($data = $form->get_data()) {

    $scripturl = get_config('local_marketingtaskform', 'scripturl');

    $payload = [
        'requestername' => $data->requestername,
        'requesteremail' => $data->requesteremail,
        'department' => $data->department,
        'tasktitle' => $data->tasktitle,
        'taskdescription' => $data->taskdescription,
        'priority' => $data->priority,
        'duedate' => userdate($data->duedate, '%Y-%m-%d'),
        'notes' => $data->notes,
        'submittedat' => date('Y-m-d H:i:s'),
    ];

    $responseok = false;

    if (!empty($scripturl)) {
        $curl = new curl();
        $options = [
            'CURLOPT_HTTPHEADER' => ['Content-Type: application/json'],
        ];
        $response = $curl->post($scripturl, json_encode($payload), $options);

        if (!empty($response)) {
            $responseok = true;
        }
    }

    redirect(
        new moodle_url('/local/marketingtaskform/index.php'),
        $responseok ? get_string('formsuccess', 'local_marketingtaskform') : get_string('formerror', 'local_marketingtaskform'),
        null,
        $responseok ? \core\output\notification::NOTIFY_SUCCESS : \core\output\notification::NOTIFY_ERROR
    );
}

echo $OUTPUT->header();

echo html_writer::start_div('marketing-form-wrapper');
echo html_writer::tag('h2', 'Marketing Task Request');
echo html_writer::tag('p', 'Please submit complete details for your marketing task request.');
$form->display();
echo html_writer::end_div();

echo $OUTPUT->footer();