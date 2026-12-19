<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Frontform;

class FrontformController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Courses';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Frontform);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('formType', __('Form Type'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));

        return $grid;
    }

    /**
     * Make a show builder.
     *
     * @param mixed   $id
     * @return Show
     */
    protected function detail($id)
    {
        $show = new Show(Frontform::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('formType', __('Form Type'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Frontform);

        $form->display('id', __('ID'));

        $form->display('formType', __('Form Type'));

        if ($form->isEditing()) {
            $id = request()->route()->parameter('frontform');
            $model = $form->model()->find($id);

            $html = '';

            $data = unserialize($model->formData);
            $html .= '<table class="table">';
                $html .= '<tr>';
                    $html .= '<th>Name</th>';
                    $html .= '<td>'.$data['uname'].'</td>';
                $html .= '</tr>';
                $html .= '<tr>';
                    $html .= '<th>Email</th>';
                    $html .= '<td>'.$data['uemail'].'</td>';
                $html .= '</tr>';
                $html .= '<tr>';
                    $html .= '<th>Phone</th>';
                    $html .= '<td>'.$data['uphone'].'</td>';
                $html .= '</tr>';
                $html .= '<tr>';
                    $html .= '<th>Subject</th>';
                    $html .= '<td>'.$data['usubject'].'</td>';
                $html .= '</tr>';
                $html .= '<tr>';
                    $html .= '<th>Message</th>';
                    $html .= '<td>'.$data['message'].'</td>';
                $html .= '</tr>';
            $html .= '</table>';

            $form->html($html, __('Form Data'));
        }

        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));

        $form->disableCreatingCheck(true);
        $form->disableEditingCheck(true);
        $form->disableViewCheck(true);
        $form->disableReset();

        return $form;
    }
}
