<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Researchproject;
use App\Models\Researchprojectsdepartment;

class ResearchProjectsController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Research projects ';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Researchproject);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('title', __('Project'));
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
        $show = new Show(Researchproject::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('title', __('Project'));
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
        $form = new Form(new Researchproject);
       
        $form->display('id', __('ID'));
        
        $form->text('principal','Principal');
         $menu_options = Researchprojectsdepartment::where('status','=','1')->pluck('department', 'department');
        $form->select('department','Department')->options($menu_options);
        $form->text('sanctioned_number','Sanctioned Letter Number');
         $form->date('date','Date')->format('YYYY-MM-DD');
        $form->text('title','Project Title');
        $form->text('duration','Duration of the Project');
        $form->text('amount','Total Sanctioned Amount');
        $form->text('project_status','Project Status');
        $form->text('funding_agency','Funding Agency');
           
        $form->date('year','Project Year')->format('YYYY');
       
        $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);

        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));

        return $form;
    }
}
