<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Fundingagencie;

class FundingAgenciesController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Funding Agencies';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Fundingagencie);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('nameOfCoordinator', __('Name of the Coordinator'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));

  $grid->disableCreateButton();

        $grid->actions(function ($actions) {
            $actions->disableDelete();
        });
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
        $show = new Show(Fundingagencie::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('nameOfCoordinator', __('Name of the Coordinator'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));

 $show->panel()->tools(function ($tools) {
            $tools->disableList();
            $tools->disableDelete();
        });
        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Fundingagencie);
        
       $form->tab('Home page', function ($form) {
             
           $form->display('id', __('ID'));
            $form->text('banner_heading', __('Banner Title'));
            $form->image('banner_image', __('Banner Image'))->move('fundingagencie')->removable();
           $form->ckeditor('content','Content');
          $form->display('created_at', __('Created At'));
          $form->display('updated_at', __('Updated At'));
       })->tab('Research areas', function ($form) {

             $form->table('research_areas', function ($table) {
            $table->text('name');
          
                 });
           
        })->tab('Contact us', function ($form) {

              $form->text('name', 'Name');
              $form->text('designation', 'Designation');
            //   $form->ckeditor('address', 'Address');
             $form->text('phone', 'Phone');
             $form->text('email', 'E Mail');
           
        });
        
        
        
        
 $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/fundingagencies/'.$form->model()->id.'/edit');
        });

        $form->tools(function (Form\Tools $tools) {
            $tools->disableDelete();
            $tools->disableList();
        });

        $form->disableCreatingCheck(true);
        $form->disableEditingCheck(true);
        $form->disableViewCheck(true);
        $form->disableReset();
        return $form;
    }
}
