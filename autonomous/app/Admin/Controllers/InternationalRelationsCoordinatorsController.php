<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Internationalrelationscoordinators;

class InternationalRelationsCoordinatorsController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'International Relations Coordinators';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Internationalrelationscoordinators);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('name', __('Name'));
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
        $show = new Show(Internationalrelationscoordinators::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('name', __('Name'));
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
        $form = new Form(new Internationalrelationscoordinators);

    

            $form->display('id', __('ID'));
           
           $form->text('name', 'Name');
            $form->text('designation', 'Designation');
             $form->text('department', 'Department');
           $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);
            
            $form->display('created_at', __('Created At'));
            $form->display('updated_at', __('Updated At'));
      

       

        return $form;
    }
}
