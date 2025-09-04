@extends('layout.user-side')
@section('title', 'Contact Us')

@section('content')
    <div class="contact-us md:py-20 py-10">
        <div class="container">
            <div class="flex justify-between max-lg:flex-col gap-y-10">
                <div class="left lg:w-2/3 lg:pr-4">
                    <div class="heading3">Drop Us A Line</div>
                    <div class="body1 text-secondary2 mt-3">Use the form below to get in touch with the sales team</div>
                    <form class="md:mt-6 mt-4">
                        <div class="grid sm:grid-cols-2 grid-cols-1 gap-4 gap-y-5">
                            <div class="name">
                                <input class="border-line px-4 py-3 w-full rounded-lg" id="username" type="text"
                                    placeholder="Your Name *" required />
                            </div>
                            <div class="email">
                                <input class="border-line px-4 pt-3 pb-3 w-full rounded-lg" id="email" type="email"
                                    placeholder="Your Email *" required />
                            </div>
                            <div class="message sm:col-span-2">
                                <textarea class="border-line px-4 pt-3 pb-3 w-full rounded-lg" id="message" rows="3"
                                    placeholder="Your Message *" required></textarea>
                            </div>
                        </div>
                        <div class="block-button md:mt-6 mt-4">
                            <button class="button-main">Send message</button>
                        </div>
                    </form>
                </div>
                <div class="right lg:w-1/4 lg:pl-4">
                    <div class="item">
                        <div class="heading4">Our Store</div>
                        <p class="mt-3">N Block, Sanjay Nagar, Ghaziabad, UP, 201002</p>
                        <p class="mt-3">📱: <span class="whitespace-nowrap">+91 9667339558</span></p>
                        <p class="mt-3">📱: <span class="whitespace-nowrap">+91 8800742107</span></p>
                        <p class="mt-1">📧: <span class="whitespace-nowrap">clothave@heritagehavenhub.com</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="map xl:h-[600px] sm:h-[500px] h-[450px] overflow-hidden">
        <iframe class="w-full h-full"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3499.830512690794!2d77.45007112543428!3d28.694716181254154!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cf1742bfe6131%3A0xb4a4e7ef01ebe156!2sBlock%20N%2C%20Sector%2023%2C%20Sanjay%20Nagar%2C%20Ghaziabad%2C%20Uttar%20Pradesh%20201002!5e0!3m2!1sen!2sin!4v1734715497995!5m2!1sen!2sin"
            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
@endsection
