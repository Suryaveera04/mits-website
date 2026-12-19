<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Criterionstat;
use App\Models\Criterionstattable;

class CriterionstattableController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Criterion Stats Table Content';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Criterionstattable);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('heading', __('DVV Clarifications'));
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
        $show = new Show(Criterionstattable::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('heading', __('DVV Clarifications'));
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
        $form = new Form(new Criterionstattable);

        $form->display('id', __('ID'));
        $form->text('metriID','Metric ID');
        $form->text('heading','DVV Clarifications');
        $galleryTab_options = Criterionstat::all()->where('status','=','1')->pluck('heading', 'id')->toArray();
        $form->select('criterionStatFor','Criterion Stat For')->options($galleryTab_options);
        $form->file('pdfFile','PDF')->move('criterion')->removable();
        $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);
        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));

        return $form;
    }
}
