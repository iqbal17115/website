<style>
.address-area {
    background-color: #f8f8f8;
    padding: 60px 0;
}

.address-area .container {
    max-width: 800px;
    margin: 0 auto;
    text-align: center;
}

.address-area .section-title {
    margin-bottom: 0px;
}

.address-area .section-title h2 {
    font-size: 36px;
    font-weight: bold;
    color: #333;
    margin-bottom: 10px;
}

.address-area .section-title p {
    font-size: 18px;
    color: #666;
}

.address-area .row {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    margin-top: 30px;
}

.address-area .col-lg-6 {
    flex: 0 0 50%;
    max-width: 50%;
    padding: 0 15px;
}

.address-area h3 {
    font-size: 24px;
    font-weight: bold;
    color: #333;
    margin-bottom: 20px;
}

.address-area p {
    font-size: 18px;
    color: #666;
    line-height: 1.5;
}

.tag-button {
    display: inline-block;
    padding: 8px 12px;
    background-color: #F44336;
    /* Replace with your primary brand color */
    color: #FFFFFF;
    /* Replace with your text color */
    border-radius: 4px;
    font-size: 14px;
    font-weight: bold;
    text-decoration: none;
}

.tag-button:hover {
    /* Add hover effects if desired */
    color: black;
    /* Replace with your text color */
}

.product {
    display: flex;
    align-items: center;
}

.product-name {
    margin-right: 10px;
    font-size: 18px;
    font-weight: bold;
}

.product-price {
    font-size: 16px;
    color: #888888;
}

.product-description {
    font-size: 14px;
    color: #333333;
}

@keyframes fade {
    from {
        opacity: 0.4;
    }

    to {
        opacity: 1;
    }
}


#top-slider {
    margin: 0 auto;
    width: 80%;
    overflow: hidden;
}

.top-slides {
    overflow: hidden;
    animation-name: fade;
    animation-duration: 1s;
    display: none;
}

.slider-img {
    width: 100%;
}

#dot {
    margin: 0 auto;
    text-align: center;
}

.dot {
    display: inline-block;
    border-radius: 50%;
    background: #d3d3d3;
    padding: 8px;
    margin: 10px 5px;
}

/* .active{
  background:black;
} */

@media (max-width:567px) {
    #top-slider {
        width: 100%;

    }
}

.justified-text {
    text-align: justify;
}

.partner-box {
    padding-top: 0px;
    padding-bottom: 40px;
}

.page-banner-area {
    padding-top: 30px;
    padding-bottom: 35px;
}

@media only screen and (min-width: 992px) {
    .container {
        max-width: 1440px;
    }
}

.default-btn {
    padding: 5px 40px 5px 10px;
}


.see-team-member-btn {
    text-align: center;
}

.see-btn {
    display: inline-block;
    padding: 10px 20px;
    background-color: #ebebeb;
    color: #333;
    text-decoration: none;
    font-weight: bold;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

.see-btn:hover {
    background-color: #ccc;
}
</style>