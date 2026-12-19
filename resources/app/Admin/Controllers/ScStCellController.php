<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Scstcell;


class ScStCellController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Scst cell';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Scstcell);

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
        $show = new Show(Scstcell::findOrFail($id));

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
        $form = new Form(new Scstcell);

        $form->tab('Home', function ($form) {

            $form->display('id', __('ID'));
            $form->text('banner_heading', __('Banner Heading'));
            $form->image('banner_image', __('Banner Image'));
            
             $form->divider('Contact Us');

             $form->text('cont_name', __('Name'));
             $form->text('cont_designation','Designation');
             $form->ckeditor('cont_address', __('Address'));
             $form->text('cont_phone', __('Phone'));
             $form->text('cont_email', __('Email'));
            
             $form->divider('Right side two card ');
               $form->text('card_heading_one', __(' Card one Heading'));
               $form->image('card_image_one', __('Card one Image'));
               $form->ckeditor('card_content_one', __('Content One'));
               
               $form->text('card_heading_two', __(' Card two Heading'));
               $form->image('card_image_two', __('Card two Image'));
               $form->ckeditor('card_content_two', __('Content two'));
            
              $form->divider('All Content with Heading');
               $form->text('lb_titleOne', __('Title First'));
               $form->ckeditor('lb_contentOne', __('Content First'));
              $form->text('lb_titleTwo', __('Title Two'));
              $form->ckeditor('lb_contentTwo', __('Content Two'));
               $form->text('lb_titleThree', __('Title Three'));
              $form->ckeditor('lb_contentThree', __('Content Three'));
              $form->text('lb_titleFour', __('Title Four'));
              $form->ckeditor('lb_contentFour', __('Content Four'));
            
              $form->text('lb_titleFive', __('Title Five'));
              $form->ckeditor('lb_contentFive', __('Content Five'));
              $form->text('lb_titleSix', __('Title Six'));
             $form->ckeditor('lb_contentSix', __('Content Six'));
        
              $form->text('lb_titleSeven', __('Title Seven'));
               $form->ckeditor('lb_contentSeven', __('Content Seven'));
               $form->text('lb_titleEight', __('Title Eight'));
              $form->ckeditor('lb_contentEight', __('Content Eight'));
        
              $form->text('lb_titleNine', __('Title Nine'));
              $form->ckeditor('lb_contentNine', __('Content Nine'));
            
        
        
        });
        
       

        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/scstcell/'.$form->model()->id.'/edit');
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
