<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Placement;

class PlacementController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Placement';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Placement);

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
        $show = new Show(Placement::findOrFail($id));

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
        $form = new Form(new Placement);
         $form->tab('Home Content', function ($form) {
        $form->display('id', __('ID'));

        $form->divider('Overview Section');
        
        $form->text('title','Title');

        $form->ckeditor('leftContent', __('Left Content'));

        $form->multipleImage('rightImage','Slide Image')->removable();

        $form->divider('Four Column Section');

        $form->image('box_icon_one','Icon One')->move('placement')->removable();
        $form->text('box_title_one','Title One');
        $form->text('box_content_one','Content One');

        $form->image('box_icon_two','Icon Two')->move('placement')->removable();
        $form->text('box_title_two','Title Two');
        $form->text('box_content_two','Content Two');

        $form->image('box_icon_three','Icon Three')->move('placement')->removable();
        $form->text('box_title_three','Title Three');
        $form->text('box_content_three','Content Three');

        $form->image('box_icon_four','Icon Four')->move('placement')->removable();
        $form->text('box_title_four','Title Four');
        $form->text('box_content_four','Content Four');

        $form->divider('Third Section');
        
        $form->text('thirdSectionHeading','Third Section Heading');

        $form->divider('Fourth Section');
        
        $form->text('fourthSectionHeading','Fourth Section Heading');
         
        //  $form->divider('Slider imge');
        //  $form->multipleImage('image','Multiple image')->move('placement')->removable();
        $form->divider();

        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));
          })->tab('Contact Us', function ($form) {

           

         $form->table('contact', ' Add Member', function ($table) {
                 
        $table->text('name');
        $table->text('designation');

        $table->text('department');

       
            });

        })->tab('Training Team', function ($form) {

           

         $form->table('trainingteam', ' Add Member', function ($table) {
                 
        $table->text('name');
       

       
            });

        });
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/placements/'.$form->model()->id.'/edit');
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
