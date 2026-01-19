<x-mail::message>
# <span style="color: #475569; font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.3em; display: block; margin-bottom: 4px; line-height: 1;">What's your</span><span style="color: #0f172a; font-size: 24px; font-weight: 900; letter-spacing: -0.05em; line-height: 1;">L<span style="color: #2563eb;">O</span>CAL TIME<span style="color: #2563eb;">?</span></span>

---

## New Problem Report

You have received a new problem report from a user.

<x-mail::panel>
**From:** {{ $data['name'] }} ([{{ $data['email'] }}](mailto:{{ $data['email'] }}))
**Subject:** {{ $data['subject'] }}
</x-mail::panel>

### Message:
{{ $data['message'] }}

<x-mail::button :url="config('app.url')">
Visit Website
</x-mail::button>

Thanks,<br>
<span style="color: #475569; font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.3em; display: block; margin-bottom: 4px; line-height: 1;">What's your</span><span style="color: #0f172a; font-size: 24px; font-weight: 900; letter-spacing: -0.05em; line-height: 1;">L<span style="color: #2563eb;">O</span>CAL TIME<span style="color: #2563eb;">?</span></span>

</x-mail::message>
