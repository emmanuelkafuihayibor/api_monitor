<?php
require_once(__DIR__ . '/../Models/Host.php');
require_once(__DIR__ . '/../Core/CSRF.php');
require_once(__DIR__ . '/../Controllers/ApiServiceController.php');

class HostController extends Host
{


    public function getAllHosts()
    {
        return $this->find_all();
    }


    public function addHost()
    {

        CSRF::validateCsrfToken();
        $host_name = trim($_POST['host_name']);
        $allowed_http = trim($_POST['allowed_http']);
        $ports = trim($_POST['ports']);
        $allow_loop_back = trim($_POST['loopback']);
        $this->setHostName($host_name);
        $this->setAllowedHttp($allowed_http);
        $this->setPorts($ports);
        $this->setAllowLoopBack($allow_loop_back);

        if ($this->save()) {
            message("Host created", "success");
            redirect('/hosts/manage');
        } else {
            redirect('/hosts/add');
        }
    }


    public function updateHost()
    {

        CSRF::validateCsrfToken();
        $host_id = trim($_POST['host_id']);
        $host_name = trim($_POST['host_name']);
        $allowed_http = trim($_POST['allowed_http']);
        $ports = trim($_POST['ports']);
        $allow_loop_back = trim($_POST['loopback']);
        $this->setHostName($host_name);
        $this->setAllowedHttp($allowed_http);
        $this->setPorts($ports);
        $this->setAllowLoopBack($allow_loop_back);
        $this->setHostId($host_id);

        if ($this->update()) {
            message("Host update successful");
            redirect('/host/edit/' . $host_id);
        } else {
            message("Failed to update host", "warning");
            redirect('/host/edit/' . $host_id);
        }
    }

    public function enableOrDisable()
    {

        $api_service_controller = new ApiServiceController();

        CSRF::validateCsrfToken();
        $host_id = trim($_POST['host_id']);
        $status = trim($_POST['status']);
        if ($this->update_host_status($host_id, $status)) {
            if ($api_service_controller->hostEnableOrDisableAllRelatedAPIS($host_id, $status)) {
                message("Host status updated. This update will affect all API services depending on this host.");
                redirect('/hosts/manage');
            }
        }
    }


    public function deleteHost()
    {
        CSRF::validateCsrfToken();

        $host_id = trim($_POST['host_id']);
        if ($this->delete($host_id)) {
            message("Host deleted");
            redirect('/hosts/manage');
        }
    }
}
