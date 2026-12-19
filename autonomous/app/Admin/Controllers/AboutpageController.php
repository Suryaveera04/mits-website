<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Aboutpage;

class AboutpageController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'About Us Page Data';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Aboutpage);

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
        $show = new Show(Aboutpage::findOrFail($id));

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
        $form = new Form(new Aboutpage);

        $form->tab('Basic Details', function ($form) {

            $form->display('id', __('ID'));
            $form->text('heading', __('Title'));
            $form->image('image','Banner Image')->move('about')->removable();
            $form->display('created_at', __('Created At'));
            $form->display('updated_at', __('Updated At'));
        
        })->tab('Overview Section', function ($form) {

            $form->text('ovsec_heading', __('Heading'));
            $form->ckeditor('ovsec_content', __('Content'));
            $form->image('ovsec_image', __('Image'))->move('about')->removable();
            $form->url('ovsec_enquire_link', __('Enquire Now Link'));
        
        })->tab('USP Section', function ($form) {

            $form->text('usp_heading_1', __('Heading One'));
            $form->ckeditor('usp_content_1', __('Content One'));
            $form->image('usp_image_1', __('Icon One'))->move('about')->removable();
            $form->divider();
            $form->text('usp_heading_2', __('Heading Two'));
            $form->ckeditor('usp_content_2', __('Content Two'));
            $form->image('usp_image_2', __('Icon Two'))->move('about')->removable();
            $form->divider();
            $form->text('usp_heading_3', __('Heading Three'));
            $form->ckeditor('usp_content_3', __('Content Three'));
            $form->image('usp_image_3', __('Icon Three'))->move('about')->removable();
        
        })->tab('Statistics Section', function ($form) {

            $form->image('stat_image', __('Background Image'))->move('about')->removable();
            $form->text('stat_1', __('Statistics One'));
            $form->text('stat_for_1', __('Statistics For One'));
            $form->divider();
            $form->text('stat_2', __('Statistics Two'));
            $form->text('stat_for_2', __('Statistics For Two'));
            $form->divider();
            $form->text('stat_3', __('Statistics Three'));
            $form->text('stat_for_3', __('Statistics For Three'));
            $form->divider();
            $form->text('stat_4', __('Statistics Four'));
            $form->text('stat_for_4', __('Statistics For Four'));
        
        })->tab('Image Slider Section', function ($form) {

            $form->text('imgslide_heading', __('Heading'));
        
        });

        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/about-us/'.$form->model()->id.'/edit');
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
