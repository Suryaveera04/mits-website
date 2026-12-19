<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Research;

class ResearchController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Research';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Research);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('heading', __('Title'));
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
        $show = new Show(Research::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('heading', __('Title'));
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
        $form = new Form(new Research);

        $form->tab('Content Section', function ($form) {

            $form->display('id', __('ID'));
            $form->text('banner_heading', __('Banner Title'));
            $form->image('banner_image', __('Banner Image'))->move('research')->removable();
            $form->text('title_one',' Title One');
            $form->ckeditor('content_one',' Content One');
            $form->text('title_two', __('Title Two'));
            $form->ckeditor('content_two',' Content Two');
            $form->divider('Enrolled Research Scholar List');
            $form->ckeditor('content_three',' Content');
            
            
            $form->display('created_at', __('Created At'));
            $form->display('updated_at', __('Updated At'));

        })->tab('Sidebar Section', function ($form) {

            $form->divider('Important Links');

           
            $form->table('impLinks', 'Important Links', function ($table) {
                $table->text('title');
                $table->text('url');
            });

           

        })->tab('Scientific Sites', function ($form) {

            $form->divider('Scientific Sites');

           
            $form->table('scientificlink', 'Scientific Sites Links', function ($table) {
                $table->text('title');
                $table->text('url');
            });

           

        })->tab('Contact Us', function ($form) {

             $form->divider('Contact One');

             $form->text('cont_name_one', __('Name'));
             $form->text('cont_designation_one','Designation');
             $form->ckeditor('cont_address_one', __('Address'));
             $form->text('cont_phone_one', __('Phone'));
             $form->text('cont_email_one', __('Email'));

             $form->divider('Contact Two');

             $form->text('cont_name_two', __('Name'));
             $form->text('cont_designation_two','Designation');
             $form->ckeditor('cont_address_two', __('Address'));
             $form->text('cont_phone_two', __('Phone'));
             $form->text('cont_email_two', __('Email'));

        });
        
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/research/'.$form->model()->id.'/edit');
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
