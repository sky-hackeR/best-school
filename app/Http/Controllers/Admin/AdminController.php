<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

use App\Models\SiteInfo as Setting;
use App\Models\Admin;
use App\Models\Carousel;
use App\Models\SchoolHistory;
use App\Models\VisionMission;
use App\Models\SchoolAnthem;
use App\Models\Gallery;
use App\Models\Management;
use App\Models\AcademicProgramme;
use App\Models\StudentLife;
use App\Models\AdmissionProcess;





use SweetAlert;
use Alert;
use Log;
use Carbon\Carbon;

class AdminController extends Controller
{
    //

    public function index(){
        $setting = Setting::first();
    
        if (!$setting || empty($setting->favicon) || empty($setting->site_name) || empty($setting->logo) || empty($setting->description)) {
            return view('admin.siteSettings', [
                'setting' => $setting
            ]);
        }

        return view('admin.home');
    }

    public function siteSettings(){
        $setting = Setting::first();
        return view('admin.siteSettings', [
            'setting' => $setting,
        ]);
    }

    public function updateSiteSettings(Request $request){
        $validator = Validator::make($request->all(), [
            'logo' => 'nullable|image',
            'favicon' => 'nullable|image',
            'description' => 'nullable|string',
            'site_name' => 'nullable|string',
            'contact_phone' => 'nullable|string',
            'contact_email' => 'nullable|email',
            'contact_address' => 'nullable|string',
        ]);
    
        if ($validator->fails()) {
            alert()->error('Error', $validator->messages()->all()[0])->persistent('Close');
            return redirect()->back();
        }
    
        $siteInfo = new Setting;
        if(!empty($request->site_info_id) && !$siteInfo = Setting::find($request->site_info_id)){
            alert()->error('Oops', 'Invalid Site Information')->persistent('Close');
            return redirect()->back();
        }
    
        if (!empty($request->site_name)) {
            $siteInfo->site_name = $request->site_name;
        }
    
        if (!empty($request->description)) {
            $siteInfo->description = $request->description;
        }
    
        if (!empty($request->contact_phone)) {
            $siteInfo->contact_phone = $request->contact_phone;
        }
    
        if (!empty($request->contact_email)) {
            $siteInfo->contact_email = $request->contact_email;
        }
    
        if (!empty($request->contact_address)) {
            $siteInfo->contact_address = $request->contact_address;
        }

        // Save logo
        $logoUrl = null;
        if ($request->hasFile('logo')) {
            $logoUrl = 'uploads/siteInfo/' .'logo'.'.'.$request->file('logo')->getClientOriginalExtension();
            $logo = $request->file('logo')->move('uploads/siteInfo', $logoUrl);
            $siteInfo->logo = $logoUrl;
        }
    
        // Save favicon
        $faviconUrl = null;
        if ($request->hasFile('favicon')) {
            $faviconUrl = 'uploads/siteInfo/' .'favicon'.'.'.$request->file('favicon')->getClientOriginalExtension();
            $favicon = $request->file('favicon')->move('uploads/siteInfo', $faviconUrl);
            $siteInfo->favicon = $faviconUrl;
        }
    
        if($siteInfo->save()){
            alert()->success('Changes Saved', 'Site information changes saved successfully')->persistent('Close');
            return redirect()->back();
        }
    
        alert()->error('Oops!', 'Something went wrong')->persistent('Close');
        return redirect()->back();
    }

    public function carousel() {
        $carousels = Carousel::all();
        return view('admin.carousel', [
            'carousels' => $carousels,
        ]);
    }

    public function newCarousel(Request $request){
        $validator = Validator::make($request->all(), [
            'tagline' => 'required|string|max:255',
            'hero_heading' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            
        ]);

        if ($validator->fails()) {
            alert()->error('Validation Error', $validator->messages()->first())->persistent('Close');
            return redirect()->back()->withInput();
        }

        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $request->tagline))) . '-' . time();
        $hashedFolder = md5(uniqid() . time());
        $folderPath = public_path("uploads/carousels/{$hashedFolder}");

        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imageName = 'banner.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($folderPath, $imageName);
            $imagePath = "uploads/carousels/{$hashedFolder}/{$imageName}";
        }

        $carousel = new Carousel([
            'tagline' => $request->tagline,
            'hero_heading' => $request->hero_heading,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'slug' => $slug,
            'upload_folder' => $hashedFolder,
            'image' => $imagePath,
            'status' => 'active', // Default to active on creation
        ]);

        if ($carousel->save()) {
            alert()->success('Success', 'Carousel created successfully')->persistent('Close');
        } else {
            alert()->error('Error', 'Failed to create carousel')->persistent('Close');
        }

        return redirect()->back();
    }

    public function updateCarousel(Request $request){
        $request->validate([
            'carousel_id' => 'required|exists:carousels,id',
            'tagline' => 'required|string|max:255',
            'hero_heading' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        $carousel = Carousel::findOrFail($request->carousel_id);
    
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $request->tagline))) . '-' . $carousel->id;
    
        if (!$carousel->upload_folder) {
            $hashedFolder = md5($carousel->id . uniqid());
            $carousel->upload_folder = $hashedFolder;
            $carousel->save();
        } else {
            $hashedFolder = $carousel->upload_folder;
        }
    
        $folderPath = public_path("uploads/carousels/{$hashedFolder}");
        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }
    
        $imageUrl = $carousel->image;
        if ($request->hasFile('image')) {
            $imageName = 'banner.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($folderPath, $imageName);
            $imageUrl = "uploads/carousels/{$hashedFolder}/{$imageName}";
        }
    
        $carousel->fill([
            'tagline' => $request->tagline,
            'hero_heading' => $request->hero_heading,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'image' => $imageUrl,
            'slug' => $slug,
        ]);
    
        if ($carousel->isDirty()) {
            if ($carousel->save()) {
                alert()->success('Success', 'Carousel updated successfully')->persistent('Close');
            } else {
                alert()->error('Oops!', 'Something went wrong while saving changes')->persistent('Close');
            }
        } else {
            alert()->info('No Changes', 'No updates were made')->persistent('Close');
        }
    
        return redirect()->back();
    }

    public function setCarouselStatus(Request $request){
        $validator = Validator::make($request->all(), [
            'carousel_id' => 'required|exists:carousels,id',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            alert()->error('Error', $validator->messages()->first())->persistent('Close');
            return redirect()->back();
        }

        $carousel = Carousel::findOrFail($request->carousel_id);
        $carousel->status = $request->status;

        if ($carousel->save()) {
            alert()->success('Updated', 'Carousel status changed successfully');
        } else {
            alert()->error('Oops!', 'Failed to update status')->persistent('Close');
        }

        return redirect()->back();
    }
    
    public function deleteCarousel(Request $request){
        $validator = Validator::make($request->all(), [
            'carousel_id' => 'required',
        ]);

        if ($validator->fails()) {
            alert()->error('Error', $validator->messages()->all()[0])->persistent('Close');
            return redirect()->back();
        }

        if(!$carousel = Carousel::find($request->carousel_id)){
            alert()->error('Oops', 'Invalid Carousel Item')->persistent('Close');
            return redirect()->back();
        }

        if($carousel->delete()) {
            alert()->success('Deleted', 'Carousel item successfully deleted');
            return redirect()->back();
        }

        alert()->error('Oops!', 'Something went wrong')->persistent('Close');
        return redirect()->back();
    }

    public function schoolHistory(){
        $history = SchoolHistory::first();
        return view('admin.schoolHistory', [
            'history' => $history,
        ]);
    }


    public function updateSchoolHistory(Request $request){
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($validator->fails()) {
            alert()->error('Error', $validator->messages()->all()[0])->persistent('Close');
            return redirect()->back();
        }

        $history = new SchoolHistory;

        if (!empty($request->history_id) && !$history = SchoolHistory::find($request->history_id)) {
            alert()->error('Oops', 'Invalid School History')->persistent('Close');
            return redirect()->back();
        }

        if (!$history->upload_folder) {
            $hashedFolder = md5($history->id . uniqid());
            $history->upload_folder = $hashedFolder;
            $history->save();
        } else {
            $hashedFolder = $history->upload_folder;
        }

        $folderPath = public_path("uploads/about/history/{$hashedFolder}");

        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        $imageUrl = $history->image;

        if ($request->hasFile('image')) {
            $imageName = 'history.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($folderPath, $imageName);
            $imageUrl = "uploads/about/history/{$hashedFolder}/{$imageName}";
        }

        $history->fill([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imageUrl,
        ]);

        if ($history->isDirty()) {
            if ($history->save()) {
                alert()->success('Success', 'School history updated successfully')->persistent('Close');
            } else {
                alert()->error('Oops!', 'Something went wrong while saving changes')->persistent('Close');
            }
        } else {
            alert()->info('No Changes', 'No updates were made')->persistent('Close');
        }

        return redirect()->back();
    }

    public function visionMission(){
        $visionMission = VisionMission::first();
        return view('admin.visionMission', [
            'visionMission' => $visionMission,
        ]);
    }

    public function updateVisionMission(Request $request){
        $validator = Validator::make($request->all(), [
            'vision'  => 'nullable|string',
            'mission' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            alert()->error('Error', $validator->messages()->all()[0])->persistent('Close');
            return redirect()->back();
        }

        $visionMission = new VisionMission;

        if (
            !empty($request->vision_mission_id)
            && !$visionMission = VisionMission::find($request->vision_mission_id)
        ) {
            alert()->error('Oops', 'Invalid Vision & Mission Record')->persistent('Close');
            return redirect()->back();
        }

        if (!empty($request->vision)) {
            $visionMission->vision = $request->vision;
        }

        if (!empty($request->mission)) {
            $visionMission->mission = $request->mission;
        }

        if ($visionMission->save()) {

            alert()->success(
                'Changes Saved',
                'Vision & Mission updated successfully'
            )->persistent('Close');

            return redirect()->back();
        }

        alert()->error('Oops!', 'Something went wrong')->persistent('Close');
        return redirect()->back();
    }

    public function schoolAnthem(){
        $anthem = SchoolAnthem::first();
        return view('admin.schoolAnthem', [
            'anthem' => $anthem,
        ]);
    }

    public function updateSchoolAnthem(Request $request){
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'chorus' => 'nullable|string',
            'stanzas' => 'nullable|array',
            'stanzas.*' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            alert()->error('Error', $validator->messages()->all()[0])->persistent('Close');
            return redirect()->back();
        }

        $anthem = new SchoolAnthem;

        if (!empty($request->anthem_id) && !$anthem = SchoolAnthem::find($request->anthem_id)) {
            alert()->error('Oops', 'Invalid School Anthem')->persistent('Close');
            return redirect()->back();
        }

        if (!empty($request->title)) {
            $anthem->title = $request->title;
        }

        if (!empty($request->chorus)) {
            $anthem->chorus = $request->chorus;
        }

        $stanzas = [];

        if ($request->has('stanzas')) {

            foreach ($request->stanzas as $stanza) {

                if (!empty(trim($stanza))) {
                    $stanzas[] = $stanza;
                }
            }
        }

        $anthem->stanzas = $stanzas;

        if ($anthem->save()) {

            alert()->success(
                'Changes Saved',
                'School anthem updated successfully'
            )->persistent('Close');

            return redirect()->back();
        }

        alert()->error('Oops!', 'Something went wrong')->persistent('Close');
        return redirect()->back();
    }

    public function gallery(){
        $galleries = Gallery::all();
        return view('admin.gallery', [
            'galleries' => $galleries,
        ]);
    }

    public function newGallery(Request $request){
        $validator = Validator::make($request->all(), [
            'category' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        if ($validator->fails()) {
            alert()->error('Validation Error', $validator->messages()->first())->persistent('Close');
            return redirect()->back()->withInput();
        }

        $hashedFolder = md5(uniqid() . time());
        $folderPath = public_path("uploads/gallery/{$hashedFolder}");

        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imageName = 'gallery.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($folderPath, $imageName);
            $imagePath = "uploads/gallery/{$hashedFolder}/{$imageName}";
        }

        $gallery = new Gallery([
            'category' => $request->category,
            'upload_folder' => $hashedFolder,
            'image' => $imagePath,
            'status' => 'active',
        ]);

        if ($gallery->save()) {
            alert()->success('Success', 'Gallery image created successfully')->persistent('Close');
        } else {
            alert()->error('Error', 'Failed to create gallery image')->persistent('Close');
        }

        return redirect()->back();
    }

    public function updateGallery(Request $request){
        $validator = Validator::make($request->all(), [
            'gallery_id' => 'required|exists:galleries,id',
            'category' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        if ($validator->fails()) {
            alert()->error('Validation Error', $validator->messages()->first())->persistent('Close');
            return redirect()->back()->withInput();
        }

        $gallery = Gallery::findOrFail($request->gallery_id);

        if (!$gallery->upload_folder) {
            $hashedFolder = md5($gallery->id . uniqid());
            $gallery->upload_folder = $hashedFolder;
            $gallery->save();
        } else {
            $hashedFolder = $gallery->upload_folder;
        }

        $folderPath = public_path("uploads/gallery/{$hashedFolder}");

        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        $imageUrl = $gallery->image;

        if ($request->hasFile('image')) {
            $imageName = 'gallery.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($folderPath, $imageName);
            $imageUrl = "uploads/gallery/{$hashedFolder}/{$imageName}";
        }

        $gallery->fill([
            'category' => $request->category,
            'image' => $imageUrl,
        ]);

        if ($gallery->save()) {
            alert()->success('Updated', 'Gallery changes updated successfully');
        } else {
            alert()->error('Oops!', 'Failed to update changes')->persistent('Close');
        }

        return redirect()->back();
    }

    public function setGalleryStatus(Request $request){
        $validator = Validator::make($request->all(), [
            'gallery_id' => 'required|exists:galleries,id',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            alert()->error('Error', $validator->messages()->first())->persistent('Close');
            return redirect()->back();
        }

        $gallery = Gallery::findOrFail($request->gallery_id);

        $gallery->status = $request->status;

        if ($gallery->save()) {
            alert()->success('Updated', 'Gallery status changed successfully');
        } else {
            alert()->error('Oops!', 'Failed to update status')->persistent('Close');
        }

        return redirect()->back();
    }

    public function deleteGallery(Request $request){
        $validator = Validator::make($request->all(), [
            'gallery_id' => 'required',
        ]);

        if ($validator->fails()) {
            alert()->error('Error', $validator->messages()->all()[0])->persistent('Close');
            return redirect()->back();
        }

        if(!$gallery = Gallery::find($request->gallery_id)){
            alert()->error('Oops', 'Invalid Gallery Item')->persistent('Close');
            return redirect()->back();
        }

        if(!empty($gallery->image) && file_exists(public_path($gallery->image))){
            @unlink(public_path($gallery->image));
        }

        if($gallery->delete()){
            alert()->success('Deleted', 'Gallery image successfully deleted');
            return redirect()->back();
        }

        alert()->error('Oops!', 'Something went wrong')->persistent('Close');
        return redirect()->back();
    }


    public function management(){
        $management = Management::all();
        return view('admin.management', [
            'management' => $management,
        ]);
    }

    public function newManagement(Request $request){

        $validator = Validator::make($request->all(), [
            'role' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if($validator->fails()){
            alert()->error('Validation Error', $validator->messages()->first())->persistent('Close');
            return redirect()->back()->withInput();
        }

        $management = new Management;

        $management->role = $request->role;
        $management->name = $request->name;

        $hashedFolder = md5(uniqid() . time());
        $folderPath = public_path("uploads/managements/{$hashedFolder}");

        if(!file_exists($folderPath)){
            mkdir($folderPath, 0777, true);
        }

        if($request->hasFile('image')){
            $imageName = 'management.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($folderPath, $imageName);

            $management->image = "uploads/managements/{$hashedFolder}/{$imageName}";
            $management->upload_folder = $hashedFolder;
        }

        if($management->save()){
            alert()->success('Success', 'Management member added successfully')->persistent('Close');
            return redirect()->back();
        }

        alert()->error('Oops!', 'Something went wrong')->persistent('Close');
        return redirect()->back();
    }

    public function updateManagement(Request $request){

        $validator = Validator::make($request->all(), [
            'management_id' => 'required|exists:management,id',
            'role' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if($validator->fails()){
            alert()->error('Validation Error', $validator->messages()->first())->persistent('Close');
            return redirect()->back()->withInput();
        }

        if(!$management = Management::find($request->management_id)){
            alert()->error('Oops', 'Invalid Management Member')->persistent('Close');
            return redirect()->back();
        }

        $management->role = $request->role;
        $management->name = $request->name;

        if(!$management->upload_folder){
            $management->upload_folder = md5($management->id . uniqid());
            $management->save();
        }

        $folderPath = public_path("uploads/managements/{$management->upload_folder}");

        if(!file_exists($folderPath)){
            mkdir($folderPath, 0777, true);
        }

        if($request->hasFile('image')){
            $imageName = 'management.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($folderPath, $imageName);

            $management->image = "uploads/managements/{$management->upload_folder}/{$imageName}";
        }

        if($management->save()){
            alert()->success('Success', 'Management member updated successfully')->persistent('Close');
            return redirect()->back();
        }

        alert()->error('Oops!', 'Something went wrong')->persistent('Close');
        return redirect()->back();
    }

    public function setManagementStatus(Request $request){

        $validator = Validator::make($request->all(), [
            'management_id' => 'required|exists:managements,id',
            'status' => 'required|in:active,inactive',
        ]);

        if($validator->fails()){
            alert()->error('Error', $validator->messages()->first())->persistent('Close');
            return redirect()->back();
        }

        $management = Management::findOrFail($request->management_id);

        $management->status = $request->status;

        if($management->save()){
            alert()->success('Updated', 'Management status updated successfully');
            return redirect()->back();
        }

        alert()->error('Oops!', 'Something went wrong')->persistent('Close');
        return redirect()->back();
    }

    public function deleteManagement(Request $request){

        $validator = Validator::make($request->all(), [
            'management_id' => 'required|exists:managements,id',
        ]);

        if($validator->fails()){
            alert()->error('Error', $validator->messages()->first())->persistent('Close');
            return redirect()->back();
        }

        if(!$management = Management::find($request->management_id)){
            alert()->error('Oops', 'Invalid Management Member')->persistent('Close');
            return redirect()->back();
        }

        if($management->delete()){
            alert()->success('Deleted', 'Management member deleted successfully');
            return redirect()->back();
        }

        alert()->error('Oops!', 'Something went wrong')->persistent('Close');
        return redirect()->back();
    }


    public function academicProgramme(){
        $programmes = AcademicProgramme::all();
        return view('admin.academicProgramme', [
            'programmes' => $programmes,
        ]);
    }

    public function newProgramme(Request $request){

        $validator = Validator::make($request->all(), [
            'programme_name' => 'required|string|max:255',
            'subjects' => 'required|array|min:1',
            'subjects.*' => 'required|string|max:255',
        ]);

        if($validator->fails()){
            alert()->error('Error', $validator->messages()->first())->persistent('Close');
            return redirect()->back()->withInput();
        }

        $programme = new AcademicProgramme;

        $programme->programme_name = $request->programme_name;
        $programme->subjects = array_values(array_filter($request->subjects));

        if($programme->save()){
            alert()->success('Success', 'Programme created successfully')->persistent('Close');
            return redirect()->back();
        }

        alert()->error('Oops!', 'Something went wrong')->persistent('Close');
        return redirect()->back();

    }

    public function updateProgramme(Request $request){

        $validator = Validator::make($request->all(), [
            'programme_id' => 'required|exists:academic_programmes,id',
            'programme_name' => 'required|string|max:255',
            'subjects' => 'required|array|min:1',
            'subjects.*' => 'required|string|max:255',
        ]);

        if($validator->fails()){
            alert()->error('Error', $validator->messages()->first())->persistent('Close');
            return redirect()->back()->withInput();
        }

        if(!$programme = AcademicProgramme::find($request->programme_id)){
            alert()->error('Oops', 'Invalid Programme')->persistent('Close');
            return redirect()->back();
        }

        $programme->programme_name = $request->programme_name;
        $programme->subjects = array_values(array_filter($request->subjects));

        if($programme->isDirty()){

            if($programme->save()){
                alert()->success('Success', 'Programme updated successfully')->persistent('Close');
                return redirect()->back();
            }

            alert()->error('Oops!', 'Something went wrong')->persistent('Close');
            return redirect()->back();
        }

        alert()->info('No Changes', 'No updates were made')->persistent('Close');
        return redirect()->back();

    }

    public function deleteProgramme(Request $request){

        $validator = Validator::make($request->all(), [
            'programme_id' => 'required|exists:academic_programmes,id',
        ]);

        if($validator->fails()){
            alert()->error('Error', $validator->messages()->first())->persistent('Close');
            return redirect()->back();
        }

        if(!$programme = AcademicProgramme::find($request->programme_id)){
            alert()->error('Oops', 'Invalid Programme')->persistent('Close');
            return redirect()->back();
        }

        if($programme->delete()){
            alert()->success('Deleted', 'Programme deleted successfully')->persistent('Close');
            return redirect()->back();
        }

        alert()->error('Oops!', 'Something went wrong')->persistent('Close');
        return redirect()->back();

    }

    public function studentLife(){
        $studentLives = StudentLife::all();
        return view('admin.studentLife', [
            'studentLives' => $studentLives,
        ]);
    }

    public function newStudentLife(Request $request){
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:club,skill,boarding',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        if ($validator->fails()) {
            alert()->error('Validation Error', $validator->messages()->first())->persistent('Close');
            return redirect()->back()->withInput();
        }

        $hashedFolder = md5(uniqid() . time());

        $folderPath = public_path("uploads/student-life/{$hashedFolder}");

        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        $imagePath = null;

        if ($request->hasFile('image')) {

            $imageName = 'image.' . $request->file('image')->getClientOriginalExtension();

            $request->file('image')->move($folderPath, $imageName);

            $imagePath = "uploads/student-life/{$hashedFolder}/{$imageName}";
        }

        $studentLife = new StudentLife();

        $studentLife->type = $request->type;
        $studentLife->title = $request->title;
        $studentLife->description = $request->description;
        $studentLife->image = $imagePath;
        $studentLife->upload_folder = $hashedFolder;
        $studentLife->status = 'active';

        if ($studentLife->save()) {

            alert()->success('Success', 'Student Life record created successfully');

            return redirect()->back();
        }

        alert()->error('Oops!', 'Something went wrong')->persistent('Close');

        return redirect()->back();
    }

    public function updateStudentLife(Request $request){
        $validator = Validator::make($request->all(), [
            'student_life_id' => 'required|exists:student_lives,id',
            'type' => 'required|in:club,skill,boarding',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        if ($validator->fails()) {

            alert()->error('Validation Error', $validator->messages()->first())->persistent('Close');

            return redirect()->back()->withInput();
        }

        $studentLife = StudentLife::findOrFail($request->student_life_id);

        if (!$studentLife->upload_folder) {

            $studentLife->upload_folder = md5(uniqid() . time());

            $studentLife->save();
        }

        $folderPath = public_path("uploads/student-life/{$studentLife->upload_folder}");

        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        $imagePath = $studentLife->image;

        if ($request->hasFile('image')) {

            $imageName = 'image.' . $request->file('image')->getClientOriginalExtension();

            $request->file('image')->move($folderPath, $imageName);

            $imagePath = "uploads/student-life/{$studentLife->upload_folder}/{$imageName}";
        }

        $studentLife->type = $request->type;
        $studentLife->title = $request->title;
        $studentLife->description = $request->description;
        $studentLife->image = $imagePath;

        if ($studentLife->save()) {

            alert()->success('Success', 'Student Life record updated successfully');

            return redirect()->back();
        }

        alert()->error('Oops!', 'Failed to update record')->persistent('Close');

        return redirect()->back();
    }

    public function setStudentLifeStatus(Request $request){
        $validator = Validator::make($request->all(), [
            'student_life_id' => 'required|exists:student_lives,id',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {

            alert()->error('Error', $validator->messages()->first())->persistent('Close');

            return redirect()->back();
        }

        $studentLife = StudentLife::findOrFail($request->student_life_id);

        $studentLife->status = $request->status;

        if ($studentLife->save()) {

            alert()->success('Updated', 'Status updated successfully');

            return redirect()->back();
        }

        alert()->error('Oops!', 'Unable to update status')->persistent('Close');

        return redirect()->back();
    }

    public function deleteStudentLife(Request $request){
        $validator = Validator::make($request->all(), [
            'student_life_id' => 'required|exists:student_lives,id',
        ]);

        if ($validator->fails()) {

            alert()->error('Error', $validator->messages()->first())->persistent('Close');

            return redirect()->back();
        }

        $studentLife = StudentLife::find($request->student_life_id);

        if (!$studentLife) {

            alert()->error('Oops!', 'Record not found')->persistent('Close');

            return redirect()->back();
        }

        if ($studentLife->delete()) {

            alert()->success('Deleted', 'Student Life record deleted successfully');

            return redirect()->back();
        }

        alert()->error('Oops!', 'Something went wrong')->persistent('Close');

        return redirect()->back();
    }

    public function admissionProcess(){
        $admissionProcess = AdmissionProcess::orderBy('step_order')->get();
        return view('admin.admissionProcess', [
            'admissionProcess' => $admissionProcess,
        ]);
    }


    



    
}
