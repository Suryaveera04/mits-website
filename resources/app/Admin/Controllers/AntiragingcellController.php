<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Antiragingcell;

class AntiragingcellController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Anti Ragging Cell';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Antiragingcell);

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
        $show = new Show(Antiragingcell::findOrFail($id));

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
        $form = new Form(new Antiragingcell);

        $form->tab('Content Section', function ($form) {

            $form->display('id', __('ID'));
            $form->text('titleBanner', __('Banner Title'));
            $form->image('bannerImage', __('Banner Image'))->move('icc')->removable();
            $form->text('title','Title');
            $form->ckeditor('content', __('Content'));
            $form->display('created_at', __('Created At'));
            $form->display('updated_at', __('Updated At'));
        })->tab('Sidebar Section', function ($form) {
            $form->divider('Contact Details');
            $form->text('cnt_heading', 'Heading');
            $form->text('cnt_help_line_email', 'Help Line');
            $form->text('cnt_name', 'Name');
            $form->text('cnt_designation', 'Designation');
            $form->ckeditor('cnt_address', 'Address');
            $form->text('cnt_phone', 'Phone');
            $form->text('cnt_email', 'E Mail');
        })->tab('Anti-ragging Cell Members', function ($form) {
            $form->divider('Member One');
            $form->text('arcm_name_one', 'Name');
            $form->text('arcm_designation_one', 'Designation');
            $form->ckeditor('arcm_address_one', 'Address');
            $form->text('arcm_phone_one', 'Phone');
            $form->text('arcm_email_one', 'E Mail');
            $form->divider('Member Two');
            $form->text('arcm_name_two', 'Name');
            $form->text('arcm_designation_two', 'Designation');
            $form->ckeditor('arcm_address_two', 'Address');
            $form->text('arcm_phone_two', 'Phone');
            $form->text('arcm_email_two', 'E Mail');
            $form->divider('Member Three');
            $form->text('arcm_name_three', 'Name');
            $form->text('arcm_designation_three', 'Designation');
            $form->ckeditor('arcm_address_three', 'Address');
            $form->text('arcm_phone_three', 'Phone');
            $form->text('arcm_email_three', 'E Mail');
             $form->divider('Member Four');
            $form->text('arcm_name_four', 'Name');
            $form->text('arcm_designation_four', 'Designation');
            $form->ckeditor('arcm_address_four', 'Address');
            $form->text('arcm_phone_four', 'Phone');
            $form->text('arcm_email_four', 'E Mail');
             $form->divider('Member Five');
            $form->text('arcm_name_five', 'Name');
            $form->text('arcm_designation_five', 'Designation');
            $form->ckeditor('arcm_address_five', 'Address');
            $form->text('arcm_phone_five', 'Phone');
            $form->text('arcm_email_five', 'E Mail');

        });
        
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/antiraggingcell/'.$form->model()->id.'/edit');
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
