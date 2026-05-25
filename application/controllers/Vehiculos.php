<?php
defined('BASEPATH') OR exit('No acceso al codigo');

class Vehiculos extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Vehiculo_model');
        $this->load->library('form_validation');
    }

    //* READ
    public function index()
    {
        $data['vehiculos'] = $this->Vehiculo_model->get_all();
        $this->load->view('vehiculos/index', $data);
    }

    //* VER DETALLES
    public function ver($id)
    {
        $data['vehiculo'] = $this->Vehiculo_model->get_by_id($id);
        $this->load->view('vehiculos/ver', $data);
    }

    //* CREATE -> mostrar formulario
    public function crear()
    {
        $this->load->view('vehiculos/form');
    }

    //* CREATE - Guardar en la Base de Datos
    public function guardar()
    {
        //? Validacion
        $this->form_validation->set_rules('marca', 'Marca', 'required');
        $this->form_validation->set_rules('modelo', 'Modelo', 'required');
        $this->form_validation->set_rules('placa', 'Placa', 'required');
        $this->form_validation->set_rules('anio_fabricacion', 'Año de Fabricacion', 'required|integer');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('vehiculos/form');
        } else {
            $data = [
                'marca'            => $this->input->post('marca'),
                'modelo'           => $this->input->post('modelo'),
                'placa'            => $this->input->post('placa'),
                'anio_fabricacion' => $this->input->post('anio_fabricacion'),
            ];
            $this->Vehiculo_model->crear($data);
            redirect('vehiculos');
        }
    }

    //* UPDATE - mostrar formulario con datos
    public function editar($id)
    {
        $data['vehiculo'] = $this->Vehiculo_model->get_by_id($id);
        $this->load->view('vehiculos/form', $data);
    }

    //* UPDATE - actualizar en la base de datos
    public function actualizar($id)
    {
        //? Validacion
        $this->form_validation->set_rules('marca', 'Marca', 'required');
        $this->form_validation->set_rules('modelo', 'Modelo', 'required');
        $this->form_validation->set_rules('placa', 'Placa', 'required');
        $this->form_validation->set_rules('anio_fabricacion', 'Año de Fabricacion', 'required|integer');

        if ($this->form_validation->run() == FALSE) {
            $data['vehiculo'] = $this->Vehiculo_model->get_by_id($id);
            $this->load->view('vehiculos/form', $data);
        } else {
            $data = [
                'marca'            => $this->input->post('marca'),
                'modelo'           => $this->input->post('modelo'),
                'placa'            => $this->input->post('placa'),
                'anio_fabricacion' => $this->input->post('anio_fabricacion'),
            ];
            $this->Vehiculo_model->actualizar($id, $data);
            redirect('vehiculos');
        }
    }

    //* ELIMINAR
    public function eliminar($id)
    {
        $this->Vehiculo_model->eliminar($id);
        redirect('vehiculos');
    }
}
?>
