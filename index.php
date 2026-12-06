 
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>The Lux Trending Designs | Crafting Refined Interiors for Modern Living</title>
    
    <meta property="og:title" content="The Lux Trending Designs | Crafting Refined Interiors for Modern Living" />
    <meta property="og:image" content="visuals/modern-living-room.webp" />
    <meta property="og:description" content="Welcome to The Lux Trending Designs. We believe home is more than just shelter; it is a canvas for your life. At The" />
    <meta name="description" content="Welcome to The Lux Trending Designs. We believe home is more than just shelter; it is a canvas for your life. At The" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&display=swap" rel="stylesheet" />
    <link rel="shortcut icon" href="logo-icon.png" type="image/x-icon" />
    
    
     
    <style>
          :root{
            --c-1: linear-gradient(0deg, #44A08D 0%, #093637 47.60%, #010314 65.23%);
            --c-2: linear-gradient(0deg, #445ca0 0%, #0a0937 47.60%, #010314 65.23%);
            --c-3: linear-gradient(0deg, #a04444 0%, #370909 47.60%, #010314 65.23%);
            --c-4: linear-gradient(0deg, #a04470 0%, #370927 47.60%, #010314 65.23%);
            --c-5: linear-gradient(0deg, #a08a44 0%, #372709 47.60%, #010314 65.23%);
            --bg: var(--c-5);
            --d-1: #44A08D;
            --d-2: #445ca0;
            --d-3: #a04444;
            --d-4: #a04470;
            --d-5: #a08a44;
            --accent: var(--d-5);
            --black: #212121;
            --dark: #010314;
            --extra-bg: #0F101E;
            --transition: 0.4s ease-in-out;
            --white: #fff;
          }

          body, html{
            height: 100%;
          }

          html {
            scroll-behavior: smooth;
          }

          body{
            direction: ltr;
            font-family: 'Inter', sans-serif !important;
            font-size: 17px;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: var(--dark);
          }

          button{
            cursor: pointer;
          }

          *{
            box-sizing: border-box;
          }

          a{
              text-decoration: none;
          }

          p {
            margin-bottom: 16px;
            font-size: 16px;
            line-height: 1.3;
          }

          ul, ol {
            margin-bottom: 16px;
            padding-left: 27px;
          }

          li {
            margin-bottom: 9px;
          }

          ul ul, ol ul, ul ol, ol ol {
            margin-bottom: 0;
          }

          ul {
            list-style-type: disc;
          }

          ol {
            list-style-type: decimal;
          }

          img{
            width: 100%;
            display: block;
          }

          .container {
            max-width: 100%;
            margin-right: auto;
            margin-left: auto;
            padding-right: 15px;
            padding-left: 15px;
            position: relative;
            overflow: hidden;
          }

          .row-2,
          .row-3,
          .row-4,
          .row-5{
            display: flex;
            flex-wrap: wrap;
            flex-direction: column;
            gap: 15px;
          }

          .col-2,
          .col-3,
          .col-4,
          .col-5{
            width: 100%;
            box-sizing: border-box;
            flex-grow: 1;
          }

          .header{
            padding: 15px 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 15px;
            color: var(--white);
          }

          .logo-box{
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            gap: 15px;
          }

          .logo-img{
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;

            img{
              width: 100%;
              height: 100%;
              object-fit: cover;
            }
          }

          .logo-title{
            color: var(--white);
            font-family: 'Abril Fatface', sans-serif;
            text-transform: uppercase;
            font-weight: 600;
            transition: var(--transition);
            font-size: 18px;
            color: var(--white);
          }

          .logo-box:hover .logo-title,
          .logo-box:focus .logo-title{
            color: var(--accent);
          }

          .nav{
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 15px;
            padding: 15px;
            width: 100%;
          }

          .nav-item{
            a{
              color: var(--white);
              transition: var(--transition);
            }

            &:hover > a,
            &:focus > a{
              color: var(--accent);
            }
          }

          .banner-area{
            background-size: cover;
            background-position: center;
            border-radius: 0 0 20px 20px;
            position: relative;
            display: flex;
            align-items: center;
            margin: 0  15px;
            overflow: hidden;

            &::before{
              content: "";
              position: absolute;
              left: 0px;
              top: 0px;
              width: 100%;
              height: 100%;
              background: var(--bg);
              border-radius: 0px 0px 20px 20px;
            }
          }

          .banner-box{
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: var(--white);
            gap: 15px;
            position: relative;
            z-index: 2;
            padding: 47px 0px;
          }

          .banner-text{
            text-align: center;
            font-size: 26px;
            font-weight: 600;
             background: linear-gradient(180deg, var(--white) 0%, var(--accent) 100%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.3;
          }

          .banner-shape-1{
            width: 200px;
            height: 200px;
            border-radius: 100%;
            overflow: hidden;
            position: absolute;
            left: -79px;
            top: 40%;
            transform: translate(0, -50%) rotate(218deg);
            background: var(--bg);
            animation: videoUp 7s linear infinite;
          }
          .banner-shape-2{
            width: 100px;
            height: 100px;
            border-radius: 100%;
            overflow: hidden;
            position: absolute;
            right: 10px;
            top: 10px;
            animation: videoLeft 5s linear infinite;
            background: var(--bg);
            transform: rotate(45deg);
          }

          @keyframes videoUp{
            0%{
              top: 40%;
            }
            50%{
              top: 60%;
            }
            100%{
              top: 40%;
            }
          }

          @keyframes videoLeft{
            0%{
              right: 10px;
            }
            50%{
              right: 50px;
            }
            100%{
              right: 10px;
            }
          }

          .module{
            padding: 40px 0;
            color: var(--white);
          }

          .title{
            font-size: 26px;
            background: linear-gradient(180deg, var(--white) 0%, var(--accent) 100%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0;
            letter-spacing: -1.5px;
            text-align: center;
            margin-bottom:  15px;
          }

          .serv-row{
            padding: 10px 0;
          }

          .serv-box{
            display: flex;
            align-items: center;
            background: var(--extra-bg);
            border: 1px solid rgba(43 44 56 / 46%);
            border-radius: 15px;
            padding:  15px;
            transition: var(--transition);
            flex-direction: column;
            gap: 10px;
            height: 100%;

            &:hover,
            &:focus{
              transform: scale(1.02) translateY(5px);
              -webkit-transform: scale(1.02) translateY(5px);
            }
          }

          .serv-text-box{
            flex-grow: 1;
          }

          .serv-img-box{
            flex-grow: 1;
          }

          .serv-img{
            width: 150px;
            height: 150px;

            img{
              width: 100%;
              height: 100%;
              object-fit: contain;
            }
          }

          .serv-text{
            line-height:1.3;
            text-align: center;
          }

          .main{
            border-radius: 20px 20px 0 0;
            position: relative;
            display: flex;
            align-items: center;
            margin: 0  15px;
            overflow: hidden;

            &::before{
              content: "";
              position: absolute;
              left: 0px;
              top: 0px;
              width: 100%;
              height: 100%;
              background: var(--bg);
              border-radius: 20px 20px 0 0;
              transform: rotate(180deg);
            }

            .container{
              position: relative;
              z-index: 2;
            }

            .price,
            .title{
              -webkit-text-fill-color: inherit;
            }
          }

          .main-img{
            width: 100%;
            height: auto;
            margin: 0 auto;

            img{
              width: 100%;
              height: 100%;
              object-fit: contain;
            }
          }

          .main-shape-1{
            width: 450px;
            height: 450px;
            border-radius: 100%;
            overflow: hidden;
            position: absolute;
            left: -79px;
            top: 40%;
            transform: translate(0, -50%) rotate(225deg);
            background: var(--bg);
          }
          .main-shape-2{
            width: 200px;
            height: 200px;
            border-radius: 100%;
            overflow: hidden;
            position: absolute;
            right: 9px;
            top: 40px;
            transform: rotate(45deg);
            background: var(--bg);
          }
          .main-shape-3{
            width: 500px;
            height: 500px;
            border-radius: 100%;
            overflow: hidden;
            position: absolute;
            right: -87px;
            bottom: -42px;
            transform: rotate(133deg);
            background: var(--bg);
          }

          .bazaTarif-box{
            display: flex;
            background: var(--extra-bg);
            border: 1px solid rgba(43 44 56 / 46%);
            border-radius: 15px;
            padding: 20px;
            transition: var(--transition);
            flex-direction: column;
            gap: 15px;
          }

          .bazaTarif-list{
            display: flex;
            flex-direction: column;
          }

          .bazaTarif-item{
            border-bottom: 1px solid rgba(43 44 56 / 46%);
            padding: 15px 0;
            display: flex;
            flex-direction: row;
            gap: 15px;
            align-items: center;
            transition: var(--transition);

            span{
              width: 10px;
              height: 10px;
              border-radius: 100%;
              overflow: hidden;
              background: var(--bg);
            }

            &:hover,
            &:focus{
              transform: scale(1.02);
              -webkit-transform: scale(1.02);
            }
          }

          .bazaTarif-item:last-child{
            border-bottom: none;
          }

          .bazaTarif-name{
            font-size: 26px;
            letter-spacing: -1.5px;
            text-align: start;
            margin-bottom: 37px;
            margin-top: 37px;
          }

          .bazaTarif-price{
            display: flex;
            flex-direction: row;
            gap: 20px;
            align-items: center;

            span{
              position: relative;
              width: 30px;
              height: 30px;
              background-color:  rgba(255 255 255 / 11%);
              border-radius: 100%;
              display: block;

              &::before{
                position: absolute;
                content: '';
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 15px;
                height: 15px;
                border-radius: 100%;
                overflow: hidden;
                background: var(--bg);
              }

            &::after{
              position: absolute;
              content: '';
              top: -55px;
              height: 50px;
              left: 50%;
              width: 1px;
              background-color: rgb(72 74 87 / 47%);
            }
            }
          }

          .qa,
          .workers,
          .form-module{
            border-radius: 0 0 20px 20px;
            position: relative;
            display: flex;
            align-items: center;
            margin: 0 15px;
            overflow: hidden;

            &::before{
              content: "";
              position: absolute;
              left: 0px;
              top: 0px;
              width: 100%;
              height: 100%;
              background: var(--bg);
              border-radius: 20px 20px 0 0;
            }

            .container{
              position: relative;
              z-index: 2;
            }
          }

          .row-70{
            display: flex;
            flex-direction: column;
            gap: 15px;
          }

          .col-70,
          .col-30{
            width: 100%;
            box-sizing: border-box;
          }

          .form-wr{
            background: var(--extra-bg);
            border: 1px solid rgba(43 44 56 / 46%);
            padding: 53px 47px 47px;
            text-align: center;
            border-radius: 15px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
          }

          .form-video{
            border-radius: 15px;
            border: 1px solid rgba(43 44 56 / 46%);
            overflow: hidden;
            width: 100%;
            height: 100%;

            video{
              width: 100%;
              height: 100%;
              object-fit: cover;
            }
          }

          .form{
            display: flex;
            flex-direction: column;
            gap: 15px;
          }

          .input-input-item__input,
          .textarea-input-item__input{
            color: #fff;
            width: 100%;
            border: 1px solid rgb(104 105 121);
            border-radius: 15px;
            background-color: transparent;
            padding: 15px  15px;
          }

          .privacy{
            color: var(--white);
            transition: var(--transition);

            &:hover,
            &:focus{
              color: var(--accent);
            }
          }

          .employee-box{
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 15px;
          }

          .employee-img{
            border-radius: 100%;
            overflow: hidden;
            width: 100%;
            height: 100%;
            border: 7px solid rgba(255 255 255 / 11%);

            img{
              width: 100%;
              height: 100%;
              object-fit: cover;
            }
          }

          .employee-name{
            text-align: center;
            font-weight: 600;
          }

          .employee-job{
            text-align: center;
            color: rgba(255, 255, 255, 0.445);
          }

          .accordion {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .accordion-item {
          background-color: var(--extra-bg);
          border: 1px solid rgba(43 44 56 / 46%);
          border-radius: 15px;
          overflow: hidden;
        }

        .accordion-header {
            cursor: pointer;
            text-align: left;
            width: 100%;
            padding:  15px;
            border-radius: 15px;
            color: var(--white);
            background-color: transparent;
            font-weight: 600;
            letter-spacing: -0.48px;
            position: relative;
            transition: var(--transition);
            border: none;
            font-size: 18px;
        }

        .accordion-header:hover {
            transform: scale(1.02);
        }
        .accordion-content {
            padding: 0  15px;
            max-height: 0;
            overflow: hidden;
            color: #CBD0D4;
            transition: max-height 0.3s ease-out, padding 0.3s ease-out;
        }
        .accordion-content.show {
            padding: 0  15px;
            max-height: max-content;
            font-size: 18px;
            margin-bottom: 0;
            background: var(--bg);
        }

        .hw-box{
          display: flex;
          align-items: center;
          justify-content: center;
          gap: 15px;
          flex-direction: column;
          border-radius: 15px;
          background: linear-gradient(320deg, rgba(255, 255, 255, 0.14) 0%, rgba(255, 255, 255, 0.00) 100%);
          box-shadow: 0px 16px 18px 0px rgba(1, 12, 50, 0.10);
          display: flex;
          align-items: center;
          padding: 27px;
          transition: var(--transition);

          &:hover,
          &:focus{
            transform: scale(1.02) translateY(5px);
          }
        }

        .hw-img{
          padding: 30px 30px;
          width: 170px;
          height: auto;

          img{
            width: 100%;
            height: 100%;
            object-fit: contain;
          }
        }

        .hw-row{
          padding: 10px 0;
        }

        .footer{
          border-radius: 20px 20px 0 0;
          position: relative;
          margin: 0 15px;
          overflow: hidden;
          padding-top: 47px;

          &::before{
            content: "";
            position: absolute;
            left: 0px;
            top: 0px;
            width: 100%;
            height: 100%;
            background: var(--bg);
            border-radius: 0 0 20px 20px;
            transform: rotate(180deg);
          }

          .container{
            position: relative;
            z-index: 2;
          }
        }

        .footer-bottom{
          position: relative;

          &::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(225deg, var(--black) 0%, rgba(255, 255, 255, 0.45) 54.98%, rgba(1, 3, 20, 0.99) 100%);
          }
        }

        .copyright{
          display: flex;
          flex-direction: row;
          gap: 8px;
          flex-wrap: wrap;
          align-items: center;
          justify-content: center;
          padding: 15px;
          color: var(--white);

          p{
            margin: 0;
          }
        }

        .footer-privacy{
          display: flex;
          flex-direction: row;
          flex-wrap: wrap;
          align-items: center;
          justify-content: center;
          gap: 15px;
          padding: 15px 0;
        }

        .footer-link{
          a{
            color: var(--white);
            transition: var(--transition);
          }

          &:hover > a,
          &:focus > a{
            color: var(--accent);
          }
        }

        .footer-logo{
          margin-bottom: 30px;
        }

        .privacy-text{
          word-break: break-all;
          overflow: hidden;
        }

        .contact-box{
          display: flex;
          flex-direction: column;
          align-items: center;
          background: var(--extra-bg);
          justify-content: center;
          gap: 15px;
          text-align: center;
          border-radius: 30px;
          margin-bottom: 30px;
          border: 1px solid rgba(43 44 56 / 46%);
          padding: 30px;
          height: 100%;

          a{
            color: var(--white);
            transition: var(--transition);
            font-weight: 600;
            word-break: break-all;

            &:hover,
            &:focus{
              color: var(--accent);
            }
          }

        }

        .contact-icon{
          width: 60px;
          height: 60px;
          display: flex;
          align-items: center;
          justify-content: center;
          border-radius: 50%;
          border: 1px solid #292A37;
          font-size: 20px;
          color: var(--white);
          line-height: 1.3;

          svg{
            width: 25px;
            height: 25px;
            object-fit: contain;
          }
        }

        .contact-adres {
          color: var(--white);
          opacity: 0.7;
          word-break: break-word;
          padding-top: 10px;
          border-top: 1px solid rgba(43 44 56 / 46%);
        }

        .map{
          margin: 20px 0;
          width: 100%;
          height: 400px;
          border-radius: 15px;
          overflow: hidden;
          border: 1px solid #292A37;

          iframe{
            width: 100%;
            height: 100%;
            object-fit: cover;
            border: none;
          }
        }

        .shedule-item{
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

          @media (min-width: 576px) {
            .container {
              max-width: 540px;
            }

            .row-5{
              flex-direction: row-reverse;
            }

            .col-5{
              width: calc(50% - 15px);
            }

            .nav{
              width: auto;
              flex-direction: row;
              flex-wrap: wrap;
            }

            .serv-box{
              flex-direction: row-reverse;
            }

            .employee-img{
              width: 170px;
              height: 170px;
            }

            .hw-box{
              flex-direction: row;

              &>div{
                flex-grow: 1;
                width: 50%;
              }
            }
          }

          @media (max-width: 767px){
            .banner-shape-1,
            .banner-shape-2{
              display: none;
            }

            .main-shape-1,
            .main-shape-3,
            .main-shape-2{
              display: none;
            }

            .form-col{
              display: none;
            }
            .form-wr {
              padding: 20px;
            }
          }

          @media (min-width: 768px){
            .container {
              max-width: 720px;
            }

            .row-2,
            .row-3,
            .row-4{
              flex-direction: row-reverse;
            }

            .col-2,
            .col-3,
            .col-4{
              width: calc(50% - 15px);
            }

            .col-5{
              width: calc((100% / 3) - 15px);
            }

            .banner-text,
            .title{
              font-size: 32px;
            }


            .serv-box{
              flex-direction: column;
            }

            .main-img{
              width: 400px;
              height: 300px;
            }

            .row-70{
              flex-direction: row-reverse;
            }

            .col-70{
              width: calc(70% - 15px);
              flex-grow: 1;
            }
            .col-30{
              width: calc(30% - 15px);
              flex-grow: 1;
            }
          }

          @media (min-width: 992px){
            .container {
              max-width: 960px;
            }

            .col-3{
              width: calc((100% / 3) - 15px);
            }

            .col-4{
              width: calc(25% - 15px);
            }

            .col-5{
              width: calc((100% / 5) - 15px);
            }

            .header{
              flex-direction: row;
              justify-content: space-between;
            }

            .logo-title{
              font-size: 28px;
            }

            .banner-box{
              padding: 100px 0 !important;
            }

            .banner-area{
              padding: 140px 0px 120px;
            }

            .banner-text,
            .title{
              font-size: 46px;
            }

            .serv-box{
              flex-direction: row-reverse;
              padding: 40px;
            }

            .main-img{
              width: 500px;
              height: 400px;
            }

            .banner-shape-1{
              width: 400px;
              height: 400px;
            }

            .banner-shape-2{
              width: 200px;
              height: 200px;
            }

            .module{
              padding: 100px 0;
            }

            .bazaTarif-price span::after{
              top: -75px;
              height: 70px;
            }

            .accordion-header {
              padding: 40px 50px;
            }

            .accordion-content {
              padding: 0 50px;
            }
            .accordion-content.show {
              padding: 40px 50px;
            }
          }

          @media (min-width: 1200px){
            .container {
              max-width: 1140px;
            }

            .employee-img{
              width: 200px;
              height: 200px;
            }
          }

          .button-1 {
            display: inline-block;
            padding: 13px 17px;
            border-radius: 10px;
            border: 1px solid var(--white);
            position: relative;
            overflow: hidden;
            transition: all 0.5s ease-in;
            z-index: 1;
            text-align: center;
          }

          .button-1::before,
          .button-1::after {
            content: '';
            position: absolute;
            top: 0;
            width: 0;
            height: 100%;
            transform: skew(15deg);
            transition: all 0.5s;
            overflow: hidden;
            z-index: -1;
          }

          .button-1::before {
            left: -10px;
            background: #124238;
          }

          .button-1::after {
            right: -10px;
            background: var(--accent);
          }

          .button-1:hover::before,
          .button-1:hover::after {
            width: 58%;
          }

          .button-1:hover span {
            color: #73edd5 ;
            transition: 0.3s;
          }

          .button-1 span {
            color: var(--white);
            font-size: 18px;
            transition: all 0.3s ease-in;
          }

          .button-2 {
            padding: 13px 18px;
            border-radius: 5px;
            border: 5px solid rgb(255, 255, 255);
            cursor: pointer;
            filter: drop-shadow(0px 0px 10px rgb(255, 255, 255));
            animation: flickering 2s linear infinite both;
            text-transform: uppercase;
            background-color: rgb(83, 82, 82);
            color: rgb(234, 234, 234);
            font-weight: 600;
            transition: 0.6s;
            box-shadow: 0px 0px 60px #1f4c65;
            display: inline-block;
            text-align: center;
            margin-top: 20px;
          }

          @keyframes flickering {
            0%,
            100% {
              opacity: 1;
            }

            41.99% {
              opacity: 1;
            }

            42% {
              opacity: 0;
            }

            43% {
              opacity: 0;
            }

            43.01% {
              opacity: 1;
            }

            47.99% {
              opacity: 1;
            }

            48% {
              opacity: 0;
            }

            49% {
              opacity: 0;
            }

            49.01% {
              opacity: 1;
            }
          }

        .button-2 span {
          font-size: 1.2rem;
        }

        .button-2:hover {
          background-color: black;
          border-radius: 0;
        }

        .button-3 {
          text-transform: uppercase;
          letter-spacing: 0.1em;
          padding: 10px 30px;
          transition: 0.5s;
          position: relative;
          font-size: 17px;
          background: #333;
          border: none;
          color: #fff;
          display: inline-block;
          margin-top: 20px;
          text-align: center;
        }

        .button-3:hover {
          letter-spacing: 0.25em;
          background: #ff1867;
          color: #ff1867;
          box-shadow: 0 0 45px #ff1867;
        }

        .button-3::before {
          content: '';
          position: absolute;
          inset: 2px;
          background: #222222;
        }

        .button-3 span {
          position: relative;
          z-index: 1;
        }

        .button-3 i {
          position: absolute;
          inset: 0;
          display: block;
        }

        .button-3 i::before {
          content: '';
          position: absolute;
          border: 2px solid #ff1867;
          width: 7px;
          height: 4px;
          top: -3.5px;
          left: 80%;
          background: #222222;
          transform: translateX(-50%);
          transition: 0.5s;
        }

        .button-3:hover i::before {
          width: 20px;
          left: 20%;
        }

        .button-3 i::after {
          content: '';
          position: absolute;
          border: 2px solid #ff1867;
          width: 7px;
          height: 4px;
          bottom: -3.5px;
          left: 20%;
          background: #222222;
          transform: translateX(-50%);
          transition: 0.5s;
        }

        .button-3:hover i::after {
          width: 20px;
          left: 80%;
        }

        .button-4 {
          cursor: pointer;
          border-radius: 5px;
          color: rgb(219, 218, 218);
          border-style: solid;
          background-color: transparent;
          border-color: rgb(219, 218, 218);
          padding: 12px 15px;
          transition: 0.2s ease;
          text-transform: uppercase;
          border-width: 2px;
          font-weight: 600;
          font-size: 18px;
          letter-spacing: 2px;
          display: inline-block;
          text-align: center;
          margin-top: 20px;
        }

        .button-4:hover {
          color: rgb(247, 247, 247);
          background-color: var(--accent);
          border-color: var(--accent);
          text-shadow: 0 0 50px white, 0 0 20px white, 0 0 15px white;
          box-shadow: 0 0 50px var(--accent), 0 0 30px var(--accent),
            0 0 60px var(--accent), 0 0 120px var(--accent);
          font-size: 20px;
          letter-spacing: 3px;
          text-align: center;
          display: inline-block;
          margin-top: 20px;
        }

        .button-5 {
          background-color: #eaf2f8;
          border: 2px solid #ddd;
          color: #000;
          padding: 15px 30px;
          cursor: pointer;
          border-radius: 5px;
          font-size: 16px;
          position: relative;
          overflow: hidden;
          transition: all 0.3s ease;
          display: inline-block;
          text-align: center;
          margin-top: 20px;
        }

        .button-5:before {
          content: "";
          position: absolute;
          right: 0;
          bottom: 0;
          width: 0;
          height: 0px;
          background-color: var(--accent);
          box-shadow: 0 0 40px rgba(255, 255, 255, 0.4);
          transition: all 0.5s ease;
        }

        .button-5:hover {
          background-color: #ddd;
          border-color: var(--accent);
        }

        .button-5:hover:before {
          height: 5%;
          width: 100%;
          animation: wave-animation 0.5s linear forwards;
        }

        @keyframes wave-animation {
          to {
            right: 100%;
          }
        }

      .button-5 span {
        position: relative;
        z-index: 1;
      }
    
.company-id{display:inline-block;margin-top:.7em;font-size:.82em;opacity:.72;letter-spacing:.04em;line-height:1.5;text-decoration:none;cursor:default;pointer-events:none;flex-shrink:0;max-width:100%;}.company-id-wrap{flex-shrink:0;max-width:100%;}
</style>
    
  </head>
  <body>

    <link rel="stylesheet" type="text/css" href="css/cookie.min.css">
<div id="privacy-consent">
	<div class="consent-content">
		<p>We use cookies to improve your experience. Read our <a href="cookie.html">Cookie Policy</a> for more details.</p>
		<div class="consent-buttons">
			<button id="accept-cookies">Accept</button>
			<button id="decline-cookies">Decline</button>
		</div>
	</div>
</div>
<script src="js/cookie.min.js"></script>
    <div class="container">
      <div class="header">
        <a href="./" class="logo-box">
          <div class="logo-img">
            <img src="logo-icon.png"  />
          </div>
          <div class="logo-title">The Lux Trending Designs</div>
        </a>
        <div class="nav">
          <div class="nav-item">
            <a href="./">Home</a>
          </div>
          <div class="nav-item">
            <a href="./#section1">Our Services</a>
          </div>
          
          <div class="nav-item">
            <a href="./#contact">Contacts</a>
          </div>
          
        </div>
      </div>
    </div>
    <div class="banner-area">
      <div class="container itemjb__field">
        <div class="banner-box">
          <div class="banner-text">Elevating Your Home With Bespoke Luxury Designs</div>
          
        </div>
      </div>
      <div class="banner-shape-1"></div>
      <div class="banner-shape-2"></div>
    </div>
    
    <div class="module" id="section1">
      <div class="container">
        <div class="title">Our Design Services</div>
        <div class="row-2 serv-row">
          <div class="col-2">
            <div class="serv-box">
              <div class="serv-text-box">
                <div class="serv-text">Bespoke interior design consultations to transform your living spaces into elegant, modern sanctuaries.</div>
              </div>
              <div class="serv-img-box">
                <div class="serv-img">
                  <img src="assets/img/features_q900.svg"  />
                </div>
              </div>
            </div>
          </div>
          <div class="col-2">
            <div class="serv-box">
              <div class="serv-text-box">
                <div class="serv-text">Expert selection of designer furniture pieces that blend functionality with timeless aesthetic appeal.</div>
              </div>
              <div class="serv-img-box">
                <div class="serv-img">
                  <img src="assets/img/features_q901.svg"  />
                </div>
              </div>
            </div>
          </div>
          <div class="col-2">
            <div class="serv-box">
              <div class="serv-text-box">
                <div class="serv-text">Professional home decor styling to add the finishing touches that define your unique personality.</div>
              </div>
              <div class="serv-img-box">
                <div class="serv-img">
                  <img src="assets/img/features_q902.svg"  />
                </div>
              </div>
            </div>
          </div>
          <div class="col-2">
            <div class="serv-box">
              <div class="serv-text-box">
                <div class="serv-text">Full-scale project management ensuring seamless execution from initial concept to final room reveal.</div>
              </div>
              <div class="serv-img-box">
                <div class="serv-img">
                  <img src="assets/img/features_q903.svg"  />
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="module main">
      <div class="container">
        <div class="title">Crafting Refined Interiors for Modern Living</div>
         
        <div class="main-img wrappertl-tag">
          <img src="visuals/modern-living-room.webp" alt="Minimal abstract luxury design logo mark" />
        </div>
        <div class="main-text"><p>Welcome to The Lux Trending Designs. We believe home is more than just shelter; it is a canvas for your life. At The Lux Trending Designs, we believe in the power of refined interiors to elevate everyday living. Our studio is dedicated to creating environments that are as functional as they are beautiful, blending modern sensibilities with timeless elegance. We focus on the details that matter—the texture of a velvet sofa, the warm glow of ambient lighting, the way a room flows when you walk through it. Our process is collaborative, ensuring that your vision is at the heart of every decision we make. We do not just furnish rooms; we curate experiences.</p><p>Every project begins with a conversation. We want to understand what makes you feel at home. Is it the clean lines of mid-century modern design, or perhaps the opulent textures of contemporary luxury? We take the time to explore your preferences, lifestyle, and the specific needs of your space. This discovery phase is crucial, as it allows us to build a foundation that is truly personal.</p><h2>Defining Your Personal Aesthetic</h2><p>Once we have a clear understanding of your aesthetic, we begin the process of translation. We take your ideas and turn them into a cohesive design concept. This involves selecting materials, colors, and textures that work in harmony. We believe that a home should reflect the people who live in it, not just the latest trends. By focusing on your unique personality, we ensure that the final result is a space you will love for years to come.</p><p>We look for the subtle cues in your lifestyle that define how you use your space. Whether you need a sanctuary for relaxation or a vibrant area for entertaining, we tailor our designs to suit your needs. Our team is committed to creating spaces that are not only beautiful but also deeply personal.</p><h2>The Art of Bespoke Furniture Selection</h2><p>Furniture is the backbone of any interior. It defines how you interact with your space. We specialize in selecting pieces that are not only beautiful but also built to last. Our team scours the market for unique, high-quality items that elevate the overall design. We look for craftsmanship, durability, and that certain something that makes a piece stand out.</p><p>Whether it is a custom-made dining table that anchors your room or a set of accent chairs that add a touch of drama, we ensure every piece serves a purpose. We consider scale, proportion, and comfort in every selection. Our goal is to create a space that feels curated, not catalog-bought. We work with artisans and established designers to bring you pieces that are as unique as your home.</p><h2>Our Approach to Interior Styling</h2><p>Styling is where the magic happens. It is the final layer of detail that brings a room to life. We focus on the elements that add warmth, character, and personality to your space. From the placement of artwork to the choice of throw pillows, we consider every detail. Our approach is intentional, ensuring that nothing feels cluttered or out of place.</p><ul><li>Custom textile selection for curtains and upholstery</li><li>Lighting fixture placement for optimal ambiance</li><li>Artistic wall treatments to add depth and interest</li><li>Strategic furniture arrangement for better flow</li><li>Refined accessory curation to reflect your personality</li><li>Greenery and botanical elements for a natural touch</li></ul><p>We believe that styling is an ongoing process. It is about creating a space that evolves with you. We help you choose pieces that can be layered and updated over time, ensuring your home always feels fresh and inviting. Our styling services are designed to be flexible, allowing you to incorporate your existing treasures while introducing new, complementary elements.</p><h2>Creating Spaces That Inspire</h2><p>A well-designed space has the power to change your mood. It can calm you after a long day or energize you in the morning. We focus on creating environments that support your well-being. This means considering factors like natural light, acoustic comfort, and the psychological impact of color. We want your home to be a place where you can truly recharge.</p><p>Our designs are rooted in the principles of <strong>elegant modern living</strong>. We avoid clutter and focus on clean, intentional spaces that allow you to breathe. We believe that luxury is not about excess; it is about quality, comfort, and the thoughtful arrangement of space. When everything has a place and a purpose, you can focus on what truly matters: living your life.</p><h2>Why Quality Design Matters</h2><p>Investing in professional design is an investment in your quality of life. A well-designed home is more functional, more comfortable, and more enjoyable to live in. It can also increase the value of your property. We take pride in our ability to deliver results that exceed expectations, time and time again. We are committed to excellence in every aspect of our work, from the initial consultation to the final reveal.</p><p>We understand that the design process can be overwhelming. That is why we are here to guide you every step of the way. We handle the logistics, the sourcing, and the coordination, so you can enjoy the transformation of your home without the stress. We are your partners in creating a space that is not just a house, but a home. At The Lux Trending Designs, we are passionate about what we do. We believe that everyone deserves a home that reflects their unique spirit. Whether you are looking to refresh a single room or redesign your entire home, we are here to help. Let us work together to create a space that inspires you every single day. Your journey to a more beautiful home starts here.</p></div>
      </div>
      <div class="main-shape-1"></div>
      <div class="main-shape-2"></div>
      <div class="main-shape-3"></div>
    </div>
    <div class="module hw">
      <div class="container">
        <div class="title">Our Design Process</div>
        <div class="row-3 hw-row">
          <div class="col-3">
            <div class="hw-box">
              <div class="hw-text">We begin by listening to your vision and understanding your unique lifestyle requirements.</div>
              <div class="hw-img">
                <img src="assets/img/features_q903.svg"  />
              </div>
            </div>
          </div>
          <div class="col-3">
            <div class="hw-box">
              <div class="hw-text">Our designers curate a selection of premium furniture and decor tailored to your space.</div>
              <div class="hw-img">
                <img src="assets/img/features_q905.svg"  />
              </div>
            </div>
          </div>
          <div class="col-3">
            <div class="hw-box">
              <div class="hw-text">We execute the final installation with precision, ensuring every detail meets our high standards.</div>
              <div class="hw-img">
                <img src="assets/img/features_q906.svg"  />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="module qa" id="qa">
      <div class="container">
        <div class="title">Frequently Asked Questions</div>
        <div class="accordion">
          <div class="accordion-item">
            <button class="accordion-header">How long does a typical design project take?</button>
            <div class="accordion-content">
              <p>Project timelines vary based on scope, but most residential redesigns take between eight to twelve weeks. We provide a detailed schedule during the initial consultation, ensuring you stay informed throughout every stage of the transformation process.</p>
            </div>
          </div>
          <div class="accordion-item">
            <button class="accordion-header">Can you work with my existing furniture?</button>
            <div class="accordion-content">
              <p>Absolutely. We believe in blending your cherished pieces with new selections to create a balanced, curated look. Our designers specialize in integrating heirloom items seamlessly into modern, sophisticated interior layouts.</p>
            </div>
          </div>
          <div class="accordion-item">
            <button class="accordion-header">What is your preferred design style?</button>
            <div class="accordion-content">
              <p>We focus on elegant modern living with refined details. However, our primary goal is reflecting your personal taste. We adapt our expertise to ensure the final result feels authentic to you and your home.</p>
            </div>
          </div>
          <div class="accordion-item">
            <button class="accordion-header">Do you offer remote design services?</button>
            <div class="accordion-content">
              <p>Yes, we provide comprehensive virtual design packages for clients outside our immediate area. We use digital tools to deliver the same high level of detail and personalized attention as our in-person consultations.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

     
    
     
    <div class="module workers" id="workers">
      <div class="container">
        <div class="title">Our People</div>
        <div class="row-5">
          <div class="col-5">
            <div class="employee-box">
              <div class="employee-img">
                <img src="assets/img/female_2026-11-18_21-33_0.webp"  />
              </div>
              <div class="employee-name">Sarah Johnson</div>
              <div class="employee-job">Lead Interior Designer</div>
            </div>
          </div>
          <div class="col-5">
            <div class="employee-box">
              <div class="employee-img">
                <img src="assets/img/male_480x270_0.webp"  />
              </div>
              <div class="employee-name">David Miller</div>
              <div class="employee-job">Senior Furniture Curator</div>
            </div>
          </div>
          <div class="col-5">
            <div class="employee-box">
              <div class="employee-img">
                <img src="assets/img/female_2026-11-18_21-33_1.webp"  />
              </div>
              <div class="employee-name">Emily Davis</div>
              <div class="employee-job">Home Decor Stylist</div>
            </div>
          </div>
          <div class="col-5">
            <div class="employee-box">
              <div class="employee-img">
                <img src="assets/img/male_480x270_1.webp"  />
              </div>
              <div class="employee-name">Robert Smith</div>
              <div class="employee-job">Project Coordinator</div>
            </div>
          </div>
          <div class="col-5">
            <div class="employee-box">
              <div class="employee-img">
                <img src="assets/img/male_480x270_2.webp"  />
              </div>
              <div class="employee-name">James Wilson</div>
              <div class="employee-job">Design Assistant</div>
            </div>
          </div>
        </div>
      </div>
    </div>
    





    
    <div class="module" id="contact">
      <div class="container">
        <div class="title">The Lux Trending Designs</div>
        <div class="row-4">
          <div class="col-4">
            <div class="contact-box">
              <div class="contact-icon">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="16"
                  height="16"
                  fill="currentColor"
                  class="bi bi-telephone"
                  viewBox="0 0 16 16"
                >
                  <path
                    d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"
                  />
                </svg>
              </div>
              <div class="contact-called">Telephone number</div>
              <a href="tel:8142448269" class="contact-link">8142448269</a>
            </div>
          </div>
          <div class="col-4">
            <div class="contact-box">
              <div class="contact-icon">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="16"
                  height="16"
                  fill="currentColor"
                  class="bi bi-envelope"
                  viewBox="0 0 16 16"
                >
                  <path
                    d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z"
                  />
                </svg>
              </div>
              <div class="contact-called">Mailing address</div>
              <a href="mailto:office@theluxtrendingdessiggns.com" class="contact-link">office@theluxtrendingdessiggns.com</a>
            </div>
          </div>
          <div class="col-4">
            <div class="contact-box">
              <div class="contact-icon">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="16"
                  height="16"
                  fill="currentColor"
                  class="bi bi-whatsapp"
                  viewBox="0 0 16 16"
                >
                  <path
                    d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"
                  />
                </svg>
              </div>
              <div class="contact-called">WhatsApp</div> 
              <a class="contact-link" href="https://wa.me/8142448269">8142448269</a>
            </div>
          </div>
          <div class="col-4">
            <div class="contact-box">
              <div class="contact-icon">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="16"
                  height="16"
                  fill="currentColor"
                  class="bi bi-geo-alt-fill"
                  viewBox="0 0 16 16"
                >
                  <path
                    d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6"
                  />
                </svg>
              </div>
              <div class="contact-called">Address Location</div>
              <div class="contact-adres">5667 | Thurber Drive | Colorado Springs | 80924 | United States</div>
            </div>
          </div>
        </div>

        
      </div>
    </div>
    
    
    
    <div class="footer sale-slideriz ">
      <div class="container">
        <a href="./" class="logo-box footer-logo">
          <div class="logo-img">
            <img src="logo-icon.png"  />
          </div>
          <div class="logo-title">The Lux Trending Designs</div>
        </a>
        <div class="footer-privacy">
          <div class="footer-link">
            <a href="Privacy.html"> Privacy policy</a>
          </div>
          <div class="footer-link">
            <a href="terms.html"> Terms & Conditions</a>
          </div>
          <div class="footer-link">
            <a href="legal-disclaimer.html"> Disclaimer</a>
          </div>
                
        </div>
        <div class="footer-bottom">
          <div class="copyright">
            <p>Copyright</p>
            <p>&#169;</p>
            <p>2026</p>
            <p>The Lux Trending Designs</p>
          </div>
        </div>
      </div>
    </div>
    <script>
 
      document.addEventListener("DOMContentLoaded", function () {
        const accordions = document.querySelectorAll(".accordion-header");
        accordions.forEach((accordion) => {
          accordion.addEventListener("click", function () {
            const content = this.nextElementSibling;
            content.classList.toggle("show");

            const allContents = document.querySelectorAll(".accordion-content");
            allContents.forEach((item) => {
              if (item !== content && item.classList.contains("show")) {
                item.classList.remove("show");
              }
            });
          });
        });
      });
    </script>
     
     
    
  </body>
</html>

