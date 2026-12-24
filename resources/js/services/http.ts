import axios from 'axios';

// Ask Laravel for JSON, including when it returns an error.
export const http = axios.create({
    headers: {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
});

export type RequestFailure = {
    message: string;
    fields: Record<string, string[]>;
};

const messages: Record<number, string> = {
    401: 'Your session ended. Sign in and try again.',
    403: 'Only the portfolio owner can do this.',
    404: 'This project no longer exists. Refresh the page.',
    419: 'Refresh the page, then try again.',
    422: 'Check the fields and try again.',
};

// Turn a failed request into messages the form can display.
export function requestFailure(error: unknown): RequestFailure {
    if (
        axios.isAxiosError<{ errors?: Record<string, string[]> }>(error) &&
        error.response
    ) {
        const { status, data } = error.response;

        return {
            message:
                messages[status] ?? 'Something went wrong. Please try again.',
            // Only validation failures (422) have messages for each field.
            fields: status === 422 ? (data.errors ?? {}) : {},
        };
    }

    return {
        message: 'The request failed. Check the connection and try again.',
        fields: {},
    };
}
