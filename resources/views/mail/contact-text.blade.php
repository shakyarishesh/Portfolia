{!! $m->name !!} sent you a message through your portfolio's contact form.

From: {!! $m->name !!} <{!! $m->email !!}>
Subject: {!! $m->subject ?: '—' !!}

{!! $m->message !!}

Reply to this email to answer {!! $m->name !!} directly.
View it in your dashboard: {!! $url !!}
