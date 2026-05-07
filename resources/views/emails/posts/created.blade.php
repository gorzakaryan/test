<!DOCTYPE html>
<html lang="hy">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Նոր հոդված</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f4f7f9; color: #333;">

<table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="border-collapse: collapse; background-color: #ffffff; margin-top: 20px; margin-bottom: 20px; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">

    <!-- Header -->
    <tr>
        <td align="center" style="padding: 30px 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <h1 style="color: #ffffff; margin: 0; font-size: 24px; letter-spacing: 1px;">Անգելա Բլոգ</h1>
        </td>
    </tr>

    <!-- Body -->
    <tr>
        <td style="padding: 20px 10px;">
            <h2 style="color: #2d3748; margin-top: 0; font-size: 18px;">Ողջույն, հարգելի ընթերցող!</h2>
            <p style="font-size: 16px; line-height: 1.6; color: #4a5568;">
                Ուրախ ենք տեղեկացնել, որ հենց նոր հրապարակվել է նոր և հետաքրքիր հոդված, որը կարող է ձեզ հետաքրքրել։
            </p>

            <!-- Post Card -->
            <div style="background-color: #edf2f7; border-radius: 10px; padding: 5px; margin: 15px 0;">
                <h3 style="margin-top: 0; color: #2d3748; font-size: 18px;">{{ $post->title }}</h3>
                <p style="font-size: 12px; color: #718096; line-height: 1.5;">
                    {{ Illuminate\Support\Str::limit($post->content, 280, '...') }}
                </p>
                <div style="margin-top: 20px;">
                    <a href="{{ url('/posts/' . $post->id) }}" style="display: inline-block; padding: 12px 25px; background-color: #667eea; color: #ffffff; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 14px; transition: background-color 0.3s ease;">
                        Կարդալ ամբողջը
                    </a>
                </div>
            </div>

            <p style="font-size: 12px; color: #a0aec0; font-style: italic;">
                Շնորհակալություն մեզ հետ լինելու համար:
            </p>
        </td>
    </tr>

    <!-- Footer -->
    <tr>
        <td style="padding: 10px 15px; background-color: #f7fafc; text-align: center; border-top: 1px solid #e2e8f0;">
            <p style="font-size: 12px; color: #cbd5e0; margin: 0;">
                © {{ date('Y') }} Բոլոր իրավունքները պաշտպանված են:
            </p>
            <div style="margin-top: 10px;">
                <a href="#" style="color: #a0aec0; text-decoration: underline; font-size: 12px;">Բաժանորդագրվել</a> |
                <a href="#" style="color: #a0aec0; text-decoration: underline; font-size: 12px;">Կայքի կանոնները</a>
            </div>
        </td>
    </tr>
</table>

</body>
</html>
