@extends('front.layout.layout')

@section('title','Home')
@section('front_content')
    @include('front.section.hero')
    @include('front.section.product')
    @include('front.section.why_choose_us')
    @include('front.section.help')
    @include('front.section.popular_product')
    @include('front.section.testimonial')
    @include('front.section.blog')
@endsection