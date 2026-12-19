<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Internationaladmissonpgfee;

class InternationalAdmissonPgFeeController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Fee Structure PG';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Internationaladmissonpgfee);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('programmes', __('Programmes'));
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
        $show = new Show(Internationaladmissonpgfee::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('programmes', __('Programmes'));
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
        $form = new Form(new Internationaladmissonpgfee);

        $form->display('id', __('ID'));
        
        $form->text('programmes','Programmes');
        $form->text('oci','OCI Seats Intake(15%)');
        $form->text('feedetails','Fee Details');

        $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);

        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));

        return $form;
    }
}
