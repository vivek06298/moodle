<?php
namespace local_marketingtaskform\form;

defined('MOODLE_INTERNAL') || die();

require_once($GLOBALS['CFG']->libdir . '/formslib.php');

class task_form extends \moodleform {
    public function definition() {
        $mform = $this->_form;

        $mform->addElement('text', 'requestername', 'Requester Name');
        $mform->setType('requestername', PARAM_TEXT);
        $mform->addRule('requestername', 'Required', 'required', null, 'client');

        $mform->addElement('text', 'requesteremail', 'Requester Email');
        $mform->setType('requesteremail', PARAM_EMAIL);
        $mform->addRule('requesteremail', 'Required', 'required', null, 'client');

        $mform->addElement('text', 'department', 'Department / Team');
        $mform->setType('department', PARAM_TEXT);

        $mform->addElement('text', 'tasktitle', 'Task Title');
        $mform->setType('tasktitle', PARAM_TEXT);
        $mform->addRule('tasktitle', 'Required', 'required', null, 'client');

        $mform->addElement('textarea', 'taskdescription', 'Task Description', 'wrap="virtual" rows="5" cols="50"');
        $mform->setType('taskdescription', PARAM_TEXT);
        $mform->addRule('taskdescription', 'Required', 'required', null, 'client');

        $priorityoptions = [
            'High' => 'High',
            'Medium' => 'Medium',
            'Low' => 'Low',
        ];
        $mform->addElement('select', 'priority', 'Priority', $priorityoptions);
        $mform->addRule('priority', 'Required', 'required', null, 'client');

        $mform->addElement('date_selector', 'duedate', 'Due Date');

        $mform->addElement('textarea', 'notes', 'Additional Notes', 'wrap="virtual" rows="4" cols="50"');
        $mform->setType('notes', PARAM_TEXT);

        $this->add_action_buttons(true, 'Submit Request');
    }
}