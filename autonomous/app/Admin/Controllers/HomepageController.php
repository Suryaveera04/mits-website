<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Homepage;

class HomepageController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Home Page Data';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Homepage);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('title', __('Title'));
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
        $show = new Show(Homepage::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('title', __('Title'));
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
        $form = new Form(new Homepage);

        $form->tab('Basic Details', function ($form) {

            $form->display('id', __('ID'));
            $form->text('title', __('Title'));
            $form->display('created_at', __('Created At'));
            $form->display('updated_at', __('Updated At'));
        
        })->tab('Welcome Section', function ($form) {

            $form->text('wlc_heading', __('Heading'));
            $form->ckeditor('wlc_content', __('Content'));
            $form->image('wlc_image', __('Image'))->move('homepage')->removable();
            $form->text('wlc_read_more_link', __('Read More Link'));
        
      
        
        })->tab('Campus Tour Section', function ($form) {

            $form->text('cmptr_heading', __('Heading'));
            $form->image('cmptr_video_bg', __('Video Thumbnail Banner'))->move('homepage')->removable();
            $form->text('cmptr_video_link', __('Video Link'));
        
       
        
        })->tab('Get Started Section', function ($form) {

            $form->text('gtst_heading', __('Heading'));
            $form->ckeditor('gtst_content', __('Content'));
            $form->image('gtst_background_image', __('Background Image'))->move('homepage')->removable();
            $form->text('gtst_download_link', __('Download Link'));
        
       
        
        
        })->tab('Become Instructor Section', function ($form) {

            $form->text('bcin_heading', __('Heading'));
            $form->ckeditor('bcin_content', __('Content'));
            $form->image('bcin_background_image', __('Background Image'))->move('homepage')->removable();
            $form->text('bcin_started_link', __('Get Started Link'));
        
        });

        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/homepage/'.$form->model()->id.'/edit');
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
