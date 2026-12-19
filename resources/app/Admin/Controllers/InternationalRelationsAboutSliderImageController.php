<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

use App\Models\Internationalrelationsliderimage;


class InternationalRelationsAboutSliderImageController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Image';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Internationalrelationsliderimage);

        $grid->column('id', __('ID'))->sortable();
      
        $grid->column('image_title', __('Title'));
        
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
        $show = new Show(Internationalrelationsliderimage::findOrFail($id));

        $show->field('id', __('ID'));
       
        $show->field('image_title', __('Title'));
        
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
        $form = new Form(new Internationalrelationsliderimage);

      

            $form->display('id', __('ID'));
             $form->select('category','Category')->options([1 => 'About', 2 => 'Internships', 3 => 'Fellowships', 4 => 'Global Immersion', 5 => 'Events', 6 => 'Workshops']);
            $form->text('image_title', __('Image Title'));
            $form->image('image', __(' Image'))->move('internationalrelation')->removable();
           
             $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);
           
            $form->display('created_at', __('Created At'));
            $form->display('updated_at', __('Updated At'));
                
       
       

        return $form;
    }
}
