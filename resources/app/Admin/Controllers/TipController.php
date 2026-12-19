<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Tip;

class TipController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Tips';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Tip);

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
        $show = new Show(Tip::findOrFail($id));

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
        $form = new Form(new Tip);

        $form->tab('Content Section', function ($form) {

            $form->display('id', __('ID'));
            $form->text('titleBanner', __('Banner Title'));
            $form->image('bannerImage', __('Banner Image'))->move('icc')->removable();
            $form->text('slogan','Pre Title');
            $form->text('title', __('Title'));
            $form->table('listOfLinks', 'Important Links', function ($table) {
                $table->text('url');
            });
            $form->display('created_at', __('Created At'));
            $form->display('updated_at', __('Updated At'));

        })->tab('Sidebar Section', function ($form) {

            $form->divider('Important Links');

            //$form->keyValue('impLinks', 'Important Links')->required('false');
            $form->table('impLinks', 'Important Links', function ($table) {
                $table->text('title');
                $table->text('url');
            });

            $form->divider('Achievements');

            //$form->keyValue('acheivements', 'Achievements')->required('false');
            $form->table('acheivements', 'Achievements', function ($table) {
                $table->text('title');
                $table->text('url');
            });

        });
        
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/tip/'.$form->model()->id.'/edit');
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
