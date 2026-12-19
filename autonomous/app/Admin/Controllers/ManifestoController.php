<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Manifesto;

class ManifestoController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Manifesto';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Manifesto);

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
        $show = new Show(Manifesto::findOrFail($id));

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
        $form = new Form(new Manifesto);

        $form->display('id', __('ID'));

        $form->image('mainBannerImage','Banner Image')->move('manifesto')->removable();

        $form->divider('Overview Section');
        
        $form->text('title','Title');

        $form->ckeditor('leftContent', __('Left Content'));

        $form->image('rightImage','Right Graph Image')->move('manifesto')->removable();
        
        $form->divider('Third Section');
        
        $form->text('thirdSectionHeading','Third Section Heading');

        $form->divider('Fourth Section');
        
        $form->text('fourthSectionHeading','Fourth Section Heading');

        $form->image('fourthsectionImage','Fourth Section Image')->move('manifesto')->removable();

        $form->divider('Contact Us Section');

        $form->image('contactImageOne','Image One')->move('manifesto')->removable();
        $form->text('contactNameOne','Name One');
        $form->text('contactDesignationOne','Designation One');
        $form->text('contactRelationOfficeOne','Relation Office One');
        $form->text('contactInstitueOne','Institue One');
        $form->ckeditor('contactAddressOne','Address One');
        $form->text('contactEmailOne','Email One');
        $form->text('contactWikiPageLinkOne','Wiki Page Link One');

        $form->image('contactImageTwo','Image Two')->move('manifesto')->removable();
        $form->text('contactNameTwo','Name Two');
        $form->text('contactDesignationTwo','Designation Two');
        $form->text('contactRelationOfficeTwo','Relation Office Two');
        $form->text('contactInstitueTwo','Institue Two');
        $form->ckeditor('contactAddressTwo','Address Two');
        $form->text('contactEmailTwo','Email Two');
        $form->text('contactWikiPageLinkTwo','Wiki Page Link Two');

        $form->image('contactImageThree','Image Three')->move('manifesto')->removable();
        $form->text('contactNameThree','Name Three');
        $form->text('contactDesignationThree','Designation Three');
        $form->text('contactRelationOfficeThree','Relation Office Three');
        $form->text('contactInstitueThree','Institue Three');
        $form->ckeditor('contactAddressThree','Address Three');
        $form->text('contactEmailThree','Email Three');
        $form->text('contactWikiPageLinkThree','Wiki Page Link Three');

        $form->divider();

        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));

        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/manifesto/'.$form->model()->id.'/edit');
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
